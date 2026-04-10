import sys

try:
    text = sys.argv[1].lower()

    if "error" in text or "not working" in text:
        category = "Technical"
        priority = "High"
    elif "account" in text or "password" in text:
        category = "Account"
        priority = "Medium"
    else:
        category = "General"
        priority = "Low"

    print(f"{category}|{priority}")

except:
    print("General|Low")