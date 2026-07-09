#!/usr/bin/env python3

import os
import shutil
import subprocess
import sys
from pathlib import Path

# Root directory of your project (where this script is located)
PROJECT_DIR = Path(__file__).resolve().parent / "app"

# File extensions to format
EXTENSIONS = {
    ".php",
    ".html",
    ".css",
    ".js",
}

# Directories to ignore
IGNORE_DIRS = {
    ".git",
    "node_modules",
    "vendor",
    "dist",
    "build",
    ".next",
    ".idea",
    ".vscode",
    "__pycache__",
}


def find_files():
    files = []

    for root, dirs, filenames in os.walk(PROJECT_DIR):
        dirs[:] = [d for d in dirs if d not in IGNORE_DIRS]

        for filename in filenames:
            path = Path(root) / filename
            if path.suffix.lower() in EXTENSIONS:
                files.append(path)

    return files


def prettier_command(file):
    ext = file.suffix.lower()

    cmd = ["npx", "prettier"]

    if ext == ".php":
        cmd.extend([
            "--plugin=@prettier/plugin-php",
            "--parser",
            "php",
        ])

    elif ext == ".html":
        cmd.extend(["--parser", "html"])

    elif ext == ".css":
        cmd.extend(["--parser", "css"])

    elif ext == ".js":
        cmd.extend(["--parser", "babel"])

    cmd.extend([
        "--write",
        str(file.relative_to(PROJECT_DIR))
    ])

    return cmd


def main():
    if shutil.which("npx") is None:
        print("Error: npx is not installed.")
        sys.exit(1)

    files = find_files()

    if not files:
        print("No supported files found.")
        return

    print(f"Found {len(files)} files.\n")

    formatted = 0
    failed = 0

    for file in files:
        print(f"Formatting: {file.relative_to(PROJECT_DIR)}")

        result = subprocess.run(
            prettier_command(file),
            cwd=PROJECT_DIR,
            capture_output=True,
            text=True,
        )

        if result.returncode == 0:
            formatted += 1
            print("✓ Done")
        else:
            failed += 1
            print(result.stderr.strip())

    print("\n-----------------------------")
    print(f"Formatted : {formatted}")
    print(f"Failed    : {failed}")
    print("-----------------------------")


if __name__ == "__main__":
    main()