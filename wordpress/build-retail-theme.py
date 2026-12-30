#!/usr/bin/env python3
"""Build the Sprint Coffee theme from the shared Fardella theme source."""

from pathlib import Path
import shutil


SOURCE = Path(__file__).resolve().parent / "fardella-theme"
DESTINATION = Path(__file__).resolve().parent / "dist" / "sprint-coffee-theme"
REPLACEMENTS = {
    "Theme Name: Fardella S.A.": "Theme Name: Sprint Coffee",
    "Theme URI: https://fardella.com.ar": "Theme URI: https://sprintcoffee.com.ar",
    "Description: Tema comercial a medida para Fardella S.A., con WooCommerce y acceso mayorista aprobado.": (
        "Description: Tienda minorista Sprint Coffee con WooCommerce."
    ),
}


def main() -> None:
    if DESTINATION.exists():
        shutil.rmtree(DESTINATION)
    DESTINATION.parent.mkdir(parents=True, exist_ok=True)
    shutil.copytree(SOURCE, DESTINATION)
    style = DESTINATION / "style.css"
    content = style.read_text(encoding="utf-8")
    for old, new in REPLACEMENTS.items():
        if content.count(old) != 1:
            raise RuntimeError(f"Expected exactly one theme header entry: {old}")
        content = content.replace(old, new, 1)
    style.write_text(content, encoding="utf-8")
    print(DESTINATION)


if __name__ == "__main__":
    main()
