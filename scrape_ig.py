# /// script
# requires-python = ">=3.10"
# dependencies = [
#     "instaloader>=4.13",
#     "requests>=2.31",
# ]
# ///
"""Scrape public Instagram posts and media by numeric user ID using instaloader."""

from __future__ import annotations

import argparse
from datetime import datetime, timezone
import json
import os
from pathlib import Path
import sys
import time
from typing import Any
from urllib.parse import urlparse

import instaloader
from instaloader.exceptions import InstaloaderException
import requests


DEFAULT_USER_ID = 31611236111


def parse_args() -> argparse.Namespace:
    """Parse command-line arguments."""
    parser = argparse.ArgumentParser(
        description="Scrape Instagram posts and media by numeric user ID."
    )
    parser.add_argument(
        "user_id",
        nargs="?",
        type=int,
        default=DEFAULT_USER_ID,
        help=f"Instagram numeric user ID (default: {DEFAULT_USER_ID})",
    )
    parser.add_argument(
        "--username",
        type=str,
        default=None,
        help="Optional fallback username if Profile.from_id fails anonymously",
    )
    parser.add_argument(
        "--output",
        type=str,
        default=None,
        help="Output directory (default: ./<user_id>)",
    )
    parser.add_argument(
        "--limit",
        type=int,
        default=30,
        help="Maximum number of posts to fetch; 0 means all (default: 30)",
    )
    parser.add_argument(
        "--delay",
        type=float,
        default=1.5,
        help="Delay in seconds between posts (default: 1.5)",
    )
    parser.add_argument(
        "--login",
        type=str,
        default=None,
        help="Instagram username for session/interactive login",
    )
    parser.add_argument(
        "--sessionid",
        type=str,
        default=None,
        help="Instagram sessionid cookie (or set IG_SESSIONID env var)",
    )
    parser.add_argument(
        "--no-download",
        action="store_true",
        help="Skip downloading media files and save JSON only",
    )
    parser.add_argument(
        "--include-videos",
        action="store_true",
        help="Also download video files alongside images",
    )
    return parser.parse_args()


def configure_auth(loader: instaloader.Instaloader, args: argparse.Namespace) -> None:
    """Configure optional authentication via sessionid cookie or login session."""
    sessionid = args.sessionid or os.environ.get("IG_SESSIONID")
    if sessionid:
        loader.context._session.cookies.set(
            "sessionid", sessionid.strip(), domain=".instagram.com"
        )
        try:
            logged_in_user = loader.test_login()
        except InstaloaderException as exc:
            print(f"[warn] sessionid verification failed: {exc}", file=sys.stderr)
            logged_in_user = None

        if logged_in_user:
            loader.context.username = logged_in_user
            print(f"[auth] Authenticated via sessionid as '{logged_in_user}'")
        else:
            print(
                "[warn] sessionid cookie was not accepted by Instagram; "
                "continuing anyway.",
                file=sys.stderr,
            )
        return

    if args.login:
        username = args.login.strip()
        try:
            loader.load_session_from_file(username)
            print(f"[auth] Loaded saved session for '{username}'")
        except FileNotFoundError:
            print(f"[auth] No saved session for '{username}', prompting interactive login...")
            loader.interactive_login(username)
            loader.save_session_to_file()
            print(f"[auth] Saved session for '{username}'")


def print_auth_guidance(user_id: int, username: str | None, err: Exception) -> None:
    """Print clear diagnostics when Instagram rejects unauthenticated access."""
    print(f"\n[error] Instagram rejected the request: {err}", file=sys.stderr)
    print(
        "\nInstagram frequently blocks anonymous API queries (401/403/429/login required).\n"
        "To run authenticated with your own account/session cookie, use one of:\n"
        f"  1) $env:IG_SESSIONID='YOUR_SESSIONID'; uv run scrape_ig.py {user_id}"
        + (f" --username {username}" if username else "")
        + "\n"
        f"  2) uv run scrape_ig.py {user_id}"
        + (f" --username {username}" if username else "")
        + " --sessionid YOUR_SESSIONID\n"
        f"  3) uv run scrape_ig.py {user_id}"
        + (f" --username {username}" if username else "")
        + " --login YOUR_IG_USERNAME",
        file=sys.stderr,
    )


def resolve_profile(
    loader: instaloader.Instaloader, user_id: int, fallback_username: str | None
) -> instaloader.Profile:
    """Resolve Instagram profile by numeric ID, with optional username fallback."""
    try:
        return instaloader.Profile.from_id(loader.context, user_id)
    except InstaloaderException as id_err:
        if fallback_username:
            print(
                f"[warn] Profile.from_id({user_id}) failed ({id_err}); "
                f"retrying with username '{fallback_username}'...",
                file=sys.stderr,
            )
            try:
                return instaloader.Profile.from_username(
                    loader.context, fallback_username
                )
            except InstaloaderException as user_err:
                print_auth_guidance(user_id, fallback_username, user_err)
                raise SystemExit(1) from user_err
        print_auth_guidance(user_id, fallback_username, id_err)
        raise SystemExit(1) from id_err


def infer_extension(url: str, default_ext: str) -> str:
    """Infer file extension from a media URL path."""
    path = urlparse(url).path
    suffix = Path(path).suffix.lower()
    if suffix in {".jpg", ".jpeg", ".png", ".webp", ".mp4", ".mov"}:
        return suffix
    return default_ext


def download_file(url: str, dest: Path) -> bool:
    """Download a single media URL to dest if it does not already exist."""
    if dest.exists() and dest.stat().st_size > 0:
        return True
    dest.parent.mkdir(parents=True, exist_ok=True)
    resp = requests.get(
        url,
        timeout=30,
        headers={
            "User-Agent": (
                "Mozilla/5.0 (Windows NT 10.0; Win64; x64) "
                "AppleWebKit/537.36 (KHTML, like Gecko) "
                "Chrome/131.0.0.0 Safari/537.36"
            )
        },
    )
    resp.raise_for_status()
    dest.write_bytes(resp.content)
    return True


def extract_media_urls(post: instaloader.Post) -> tuple[list[str], list[str]]:
    """Collect image URLs and optional carousel video URLs for a post."""
    image_urls: list[str] = []
    video_urls: list[str] = []

    if post.typename == "GraphSidecar":
        for node in post.get_sidecar_nodes():
            if getattr(node, "display_url", None):
                image_urls.append(node.display_url)
            if getattr(node, "is_video", False) and getattr(node, "video_url", None):
                video_urls.append(node.video_url)
    else:
        if post.url:
            image_urls.append(post.url)
        if post.is_video and post.video_url:
            video_urls.append(post.video_url)

    return image_urls, video_urls


def build_profile_dict(profile: instaloader.Profile) -> dict[str, Any]:
    """Serialize profile metadata to a JSON-friendly dict."""
    return {
        "id": profile.userid,
        "username": profile.username,
        "full_name": profile.full_name,
        "biography": profile.biography,
        "followers": profile.followers,
        "following": profile.followees,
        "mediacount": profile.mediacount,
        "is_private": profile.is_private,
        "profile_pic_url": profile.profile_pic_url,
    }


def write_output(
    output_dir: Path, profile_data: dict[str, Any], posts: list[dict[str, Any]]
) -> Path:
    """Write scraped profile and posts to <output_dir>/posts.json."""
    output_dir.mkdir(parents=True, exist_ok=True)
    out_path = output_dir / "posts.json"
    payload = {
        "scraped_at": datetime.now(timezone.utc).isoformat(),
        "profile": profile_data,
        "fetched_count": len(posts),
        "posts": posts,
    }
    out_path.write_text(
        json.dumps(payload, indent=2, ensure_ascii=False), encoding="utf-8"
    )
    return out_path


def main() -> int:
    """Entry point for Instagram scraping CLI."""
    args = parse_args()
    output_dir = Path(args.output) if args.output else Path(str(args.user_id))
    media_dir = output_dir / "media"

    loader = instaloader.Instaloader(
        download_pictures=False,
        download_videos=False,
        save_metadata=False,
        compress_json=False,
        quiet=True,
    )
    configure_auth(loader, args)

    profile = resolve_profile(loader, args.user_id, args.username)
    profile_data = build_profile_dict(profile)
    print(
        f"[profile] @{profile.username} (ID: {profile.userid}) | "
        f"posts: {profile.mediacount} | private: {profile.is_private}"
    )

    posts_data: list[dict[str, Any]] = []
    downloaded_count = 0
    partial_error: str | None = None

    try:
        for idx, post in enumerate(profile.get_posts(), start=1):
            if args.limit > 0 and idx > args.limit:
                break

            image_urls, video_urls = extract_media_urls(post)
            local_files: list[str] = []

            if not args.no_download:
                for media_idx, img_url in enumerate(image_urls, start=1):
                    ext = infer_extension(img_url, ".jpg")
                    rel_path = Path("media") / f"{post.shortcode}_{media_idx}{ext}"
                    dest = output_dir / rel_path
                    try:
                        download_file(img_url, dest)
                        local_files.append(rel_path.as_posix())
                        downloaded_count += 1
                    except requests.RequestException as exc:
                        print(
                            f"[warn] Failed to download {img_url}: {exc}",
                            file=sys.stderr,
                        )

                if args.include_videos:
                    for vid_idx, vid_url in enumerate(video_urls, start=1):
                        ext = infer_extension(vid_url, ".mp4")
                        rel_path = (
                            Path("media") / f"{post.shortcode}_vid_{vid_idx}{ext}"
                        )
                        dest = output_dir / rel_path
                        try:
                            download_file(vid_url, dest)
                            local_files.append(rel_path.as_posix())
                            downloaded_count += 1
                        except requests.RequestException as exc:
                            print(
                                f"[warn] Failed to download {vid_url}: {exc}",
                                file=sys.stderr,
                            )

            ts = post.date_utc
            if ts.tzinfo is None:
                ts = ts.replace(tzinfo=timezone.utc)

            posts_data.append(
                {
                    "shortcode": post.shortcode,
                    "url": f"https://www.instagram.com/p/{post.shortcode}/",
                    "timestamp": ts.isoformat(),
                    "typename": post.typename,
                    "caption": post.caption or "",
                    "likes": post.likes,
                    "comments": post.comments,
                    "is_video": post.is_video,
                    "video_url": post.video_url if post.is_video else None,
                    "image_urls": image_urls,
                    "local_files": local_files,
                }
            )
            print(
                f"  [{len(posts_data)}] {post.shortcode} | "
                f"{len(image_urls)} image(s) | {len(local_files)} saved"
            )

            if args.delay > 0 and (args.limit == 0 or idx < args.limit):
                time.sleep(args.delay)
    except InstaloaderException as exc:
        partial_error = str(exc)
        print(
            f"\n[warn] Stopped mid-pagination due to Instagram error: {exc}",
            file=sys.stderr,
        )

    out_path = write_output(output_dir, profile_data, posts_data)
    print(
        f"\n[done] @{profile.username} (ID {profile.userid}): "
        f"fetched {len(posts_data)}/{profile.mediacount} posts, "
        f"downloaded {downloaded_count} file(s) -> {out_path}"
    )

    if partial_error and not posts_data:
        print_auth_guidance(args.user_id, args.username, RuntimeError(partial_error))
        return 1
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
