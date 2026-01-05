
import os
import sys

target_file = r'c:\xampp\htdocs\ScienceClub\science_club_history.html'
js_source = r'C:\Users\Corn\.gemini\antigravity\brain\ac5a33b0-044e-4ca0-9247-f54f6a83e38c\repair_history.js'

print(f"Reading target: {target_file}")
try:
    with open(target_file, 'r', encoding='utf-8') as f:
        content = f.read()
except FileNotFoundError:
    print("Target file not found")
    sys.exit(1)

print(f"Reading source: {js_source}")
try:
    with open(js_source, 'r', encoding='utf-8') as f:
        new_js = f.read()
except FileNotFoundError:
    print("Source JS file not found")
    sys.exit(1)

# Find where to start replacement
# Priority 1: const API_URL
start_marker = "const API_URL = 'api.php';"
start_idx = content.find(start_marker)

if start_idx == -1:
    print("Marker 'const API_URL' not found. Trying 'let allTerms'.")
    start_marker = "let allTerms = [];"
    start_idx = content.find(start_marker)

if start_idx == -1:
    print("Marker 'let allTerms' not found. Trying function signature.")
    start_marker = "async function checkLogin"
    start_idx = content.find(start_marker)

if start_idx == -1:
    print("No logic markers found. Finding last <script> tag.")
    # Find the last <script> tag in the file, usually the main logic block
    last_script = content.rfind('<script>')
    if last_script != -1:
        start_idx = last_script + len('<script>')
        print(f"Found <script> at {last_script}")
    else:
        print("CRITICAL: No <script> tag found in file.")
        sys.exit(1)
else:
    print(f"Found marker at index {start_idx}")

# Find where to end replacement
# We replace until </script>
end_idx = content.find('</script>', start_idx)

if end_idx == -1:
    print("Could not find closing </script> tag after start index.")
    sys.exit(1)

print(f"Replacing content from {start_idx} to {end_idx} ({end_idx - start_idx} chars)")

# Construct new content
before = content[:start_idx]
after = content[end_idx:]

new_content = before + "\n" + new_js + "\n" + after

# Write back
with open(target_file, 'w', encoding='utf-8') as f:
    f.write(new_content)

print("Repair complete.")
