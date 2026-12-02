
from playwright.sync_api import sync_playwright
import json

with sync_playwright() as p:
    # Launch browser
    browser = p.chromium.launch(headless=True)
    page = browser.new_page()
    
    # Navigate to VZ3 login
    print("Navigating to VZ3...")
    page.goto("https://v3.verbranntezone.ch/index.php", wait_until="domcontentloaded")
    
    # Fill login form
    page.fill('input[name="nick"]', "HeinerWallace")
    page.fill('input[name="passwort"]', "heiner1986#")
    
    # Submit login
    submit_btn = page.query_selector('input[type="submit"]')
    if submit_btn:
        submit_btn.click()
        page.wait_for_load_state("networkidle")
    
    print(f"Page title: {page.title()}")
    print(f"URL after login: {page.url}")
    
    # Navigate to lebewesenlist.php
    print("\nNavigating to creatures page...")
    page.goto("https://v3.verbranntezone.ch/lebewesenlist.php", wait_until="domcontentloaded")
    
    # Wait for content to load (may be AJAX)
    page.wait_for_timeout(3000)
    
    # Get page content
    content = page.content()
    print(f"Page size: {len(content)} bytes")
    
    # Look for creature data in the page
    creatures = []
    
    # Try to find table rows with creature data
    rows = page.query_selector_all('table tr')
    print(f"\nFound {len(rows)} table rows")
    
    for i, row in enumerate(rows):
        cells = row.query_selector_all('td')
        if len(cells) >= 5:  # Should have multiple columns for creature data
            cell_texts = [cell.inner_text().strip() for cell in cells]
            if any(text.isdigit() or text.isalpha() for text in cell_texts):
                creatures.append(cell_texts)
                print(f"Row {i}: {cell_texts[:6]}")
    
    # Also try to get all text content
    all_text = page.inner_text('body')
    
    # Save to file
    with open('/home/fabian/Wasteland-RE-2026/lebewesen_browser_extracted.txt', 'w') as f:
        f.write(f"Total creatures found: {len(creatures)}\n")
        for c in creatures:
            f.write('|'.join(c) + '\n')
    
    print(f"\nSaved {len(creatures)} creatures to file")
    
    browser.close()
