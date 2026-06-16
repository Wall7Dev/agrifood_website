import os
import re

html_path = r"c:\Users\Gho$t\Desktop\Github Desktop\tropicalagrifoods-theme\Web Content-Tropical AgriFoods --anti.htm"
output_path = r"c:\Users\Gho$t\Desktop\Github Desktop\tropicalagrifoods-theme\extracted_content.md"

def clean_html(html_content):
    # Find everything in body
    body_match = re.search(r'<body[^>]*>(.*?)</body>', html_content, re.DOTALL | re.IGNORECASE)
    if body_match:
        content = body_match.group(1)
    else:
        content = html_content

    # Remove style tags, xml tags, script tags
    content = re.sub(r'<style[^>]*>.*?</style>', '', content, flags=re.DOTALL | re.IGNORECASE)
    content = re.sub(r'<script[^>]*>.*?</script>', '', content, flags=re.DOTALL | re.IGNORECASE)
    content = re.sub(r'<xml[^>]*>.*?</xml>', '', content, flags=re.DOTALL | re.IGNORECASE)
    content = re.sub(r'<!--.*?-->', '', content, flags=re.DOTALL)

    # Replace formatting tags
    # Word headings often look like <p class="MsoHeading" ...> or <h1>
    # Let's map headings
    def replace_heading(match):
        level = match.group(1)
        text = re.sub(r'<[^>]+>', '', match.group(2)).strip()
        if not text:
            return ""
        return f"\n\n{'#' * int(level)} {text}\n\n"
        
    content = re.sub(r'<h([1-6])[^>]*>(.*?)</h\1>', replace_heading, content, flags=re.DOTALL | re.IGNORECASE)

    # Word paragraphs
    def replace_p(match):
        text = re.sub(r'<[^>]+>', '', match.group(1)).strip()
        text = re.sub(r'\s+', ' ', text)
        if not text:
            return ""
        # Check if it looks like a list item or heading
        return f"\n\n{text}\n\n"

    content = re.sub(r'<p[^>]*>(.*?)</p>', replace_p, content, flags=re.DOTALL | re.IGNORECASE)

    # Clean up other tags
    content = re.sub(r'<[^>]+>', '', content)

    # Fix multiple newlines and spaces
    content = re.sub(r'\n{3,}', '\n\n', content)
    content = re.sub(r'&nbsp;', ' ', content)
    content = re.sub(r'&amp;', '&', content)
    content = re.sub(r'&lt;', '<', content)
    content = re.sub(r'&gt;', '>', content)
    content = re.sub(r'&#8217;', "'", content)
    content = re.sub(r'&#8220;', '"', content)
    content = re.sub(r'&#8221;', '"', content)
    content = re.sub(r'&#8211;', '-', content)
    content = re.sub(r' +', ' ', content)

    return content.strip()

def main():
    print(f"Reading {html_path}...")
    # Try different encodings
    encodings = ['utf-16', 'utf-8', 'latin-1', 'cp1252']
    html_content = None
    for enc in encodings:
        try:
            with open(html_path, 'r', encoding=enc) as f:
                html_content = f.read()
            print(f"Successfully read using encoding: {enc}")
            break
        except Exception as e:
            print(f"Failed with encoding {enc}: {e}")
            continue

    if not html_content:
        print("Failed to read HTML file with any encoding.")
        return

    cleaned = clean_html(html_content)
    with open(output_path, 'w', encoding='utf-8') as f:
        f.write(cleaned)
    print(f"Cleaned content written to {output_path}")

if __name__ == '__main__':
    main()
