#!/usr/bin/env python3
"""Local Wave 2B checks: redirects, contrast, tap targets, CSS wiring."""
from __future__ import annotations

import re
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
ERRORS: list[str] = []


def fail(msg: str) -> None:
    ERRORS.append(msg)
    print(f"FAIL  {msg}")


def ok(msg: str) -> None:
    print(f"PASS  {msg}")


def rel_luminance(rgb: tuple[float, float, float]) -> float:
    def chan(c: float) -> float:
        c = c / 255.0
        return c / 12.92 if c <= 0.04045 else ((c + 0.055) / 1.055) ** 2.4

    r, g, b = (chan(x) for x in rgb)
    return 0.2126 * r + 0.7152 * g + 0.0722 * b


def contrast(a: tuple[float, float, float], b: tuple[float, float, float]) -> float:
    l1, l2 = rel_luminance(a), rel_luminance(b)
    lighter, darker = max(l1, l2), min(l1, l2)
    return (lighter + 0.05) / (darker + 0.05)


def mix(ink: tuple[int, int, int], paper: tuple[int, int, int], ink_pct: float) -> tuple[float, float, float]:
    p = ink_pct / 100.0
    return tuple(ink[i] * p + paper[i] * (1 - p) for i in range(3))  # type: ignore[return-value]


def main() -> int:
    sprint = (ROOT / "inc/sprint-wave2b.php").read_text(encoding="utf-8")
    css = (ROOT / "assets/css/hotfix-212.css").read_text(encoding="utf-8")
    perf = (ROOT / "inc/perf.php").read_text(encoding="utf-8")

    redirects = {
        "/sitemap.xml": "/sitemap_index.xml",
        "/tavavot-proposol-arshad-va-doctori": "/rahnamay-tadvin-propozal-arshad-doktori/",
        "/research-gap": "/how-to-find-research-gap/",
        "/research-rules": "/fair-use-policy/",
    }
    for src, dest in redirects.items():
        if src not in sprint or dest not in sprint:
            fail(f"redirect map missing {src} -> {dest}")
        else:
            ok(f"redirect {src} -> {dest}")

    paper = (0xFF, 0xFF, 0xFF)
    muted = (0x4B, 0x5C, 0x56)
    quiet = (0x5A, 0x6A, 0x64)
    muted_ratio = contrast(muted, paper)
    quiet_ratio = contrast(quiet, paper)
    text = (0x2C, 0x3D, 0x37)
    text_ratio = contrast(text, (0xF3, 0xF7, 0xF5))
    if "#4b5c56" not in css or "#5a6a64" not in css:
        fail("CSS does not set the contrast-passing muted/quiet hex tokens")
    if muted_ratio < 7.0:
        fail(f"muted contrast {muted_ratio:.2f} < 7")
    else:
        ok(f"muted contrast {muted_ratio:.2f}:1")
    if quiet_ratio < 5.6:
        fail(f"quiet contrast {quiet_ratio:.2f} < 5.6")
    else:
        ok(f"quiet contrast {quiet_ratio:.2f}:1")
    if text_ratio < 7.0:
        fail(f"builder chip text contrast {text_ratio:.2f} < 7")
    else:
        ok(f"builder chip text contrast {text_ratio:.2f}:1")

    for needle in (
        "min-width: 44px",
        "min-height: 44px",
        "min-height: 48px",
        "font-size: 16px",
        ".tz-hub-band",
        "#stats-tools-hub",
        ".tz-table-scroll",
        "padding-block-end: 154px",
        "scroll-padding-bottom: 128px",
    ):
        # stats-tools-hub is markup id; CSS styles .tz-hub-band. Check CSS needles only.
        if needle == "#stats-tools-hub":
            continue
        if needle not in css:
            fail(f"CSS missing {needle}")
        else:
            ok(f"CSS has {needle}")

    if "stats-tools-hub" not in sprint or "tz-hub-band" not in sprint:
        fail("hub ids missing from sprint PHP")
    else:
        ok("hub ids present in sprint PHP")

    if "AggregateRating" in sprint or "AggregateRating" in css:
        fail("AggregateRating found")
    else:
        ok("zero AggregateRating in sprint files")

    if "v2-responsive.css" not in perf or "hotfix-212.css" not in perf:
        fail("perf.php missing v2 or hotfix-212 wiring")
    else:
        ok("perf.php wires v2 list and hotfix-212")

    # JSON-LD shape used by existing FAQ collector
    seo = (ROOT / "inc/seo.php").read_text(encoding="utf-8")
    if "'@type'      => 'FAQPage'" not in seo and '"@type" => "FAQPage"' not in seo:
        fail("FAQPage JSON-LD emitter missing")
    else:
        ok("FAQPage JSON-LD emitter present")

    noindex = re.search(
        r"function teznevise_should_noindex\(\) \{[\s\S]*?\$noindex_slugs = array\(([\s\S]*?)\);",
        seo,
    )
    if not noindex:
        fail("noindex slug list is readable")
    elif "'fair-use-policy'" in noindex.group(1):
        fail("fair-use-policy is still a noindex slug")
    else:
        ok("fair-use-policy stays indexable")

    compat = (ROOT / "inc/frontend-compat.php").read_text(encoding="utf-8")
    if "$_POST['email']" not in compat or "Reply-To:" not in compat:
        fail("lead handler omits email or Reply-To")
    else:
        ok("lead handler keeps email and Reply-To")
    if "wp_die( esc_html__( 'درخواست نامعتبر است. لطفاً دوباره تلاش کنید.'" in compat:
        fail("expired lead nonce still hard-dies")
    elif "'expired'" not in compat or "دوباره تلاش کنید" not in compat:
        fail("expired nonce retry message missing")
    else:
        ok("expired nonce returns a Persian retry")

    if ERRORS:
        print(f"{len(ERRORS)} checks failed", file=sys.stderr)
        return 1
    print("wave2b python checks passed")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
