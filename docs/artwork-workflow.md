# SDC staging artwork transfer

The owner should not have to download or manually upload generated design artwork.

Verified 2026-12-12: a 1024×576 WebP (60,978 bytes) was transferred from the ChatGPT working container through a temporary private Google Drive text file into a binary GitHub blob. Git blob SHA-1: 71874b78acfb52a11b800b6f5247096a6f747bf3; SHA-256: c1121ad96c25451e2af62d2a6e67ed19f880aca4b723f6eeaad7fc245e53b06b. Published in main by e7105f8e7f9b63af38a45d6524274b57c5437f1c. Temporary Drive file was trashed. Hosting delivery has not yet been verified.

## Repeatable chat workflow for public design artwork
1. Prepare and optimize local image bytes; calculate SHA-256 and the Git blob SHA-1 locally. For the latter, hash the ASCII header "blob <byte-count>" followed by a NUL and the original bytes.
2. If the chat environment cannot pass local bytes directly to the GitHub binary tool, write a temporary TXT containing only base64 of the image. Use the connected Drive document import with keep_source_file_type and a unique temporary title. Do not share it publicly. Fetch the raw text within the tool execution and pass it directly to GitHub create_blob with encoding base64. Do not print image payloads in chat. Verify blob SHA matches the local SHA exactly; abort on mismatch or truncation.
3. Create a tree based on the observed main head, add only intended theme image paths, create a commit with that head as parent, inspect diff and read back the binary blob and unaffected key files. Move main by non-forced update with expected head. Recheck actual main. Trash only the temporary Drive transfer files after successful verification. Keep credentials, real customer data and private business images out of this public repository.
4. Existing host Cron deploys the theme. Verify staging via the read-only GitHub Actions workflow Verify SDC staging artwork. It compares actual HTTPS image bytes with the checkout. Never treat a Git commit as proof of live delivery. If no workflow run or success is observed, report hosting delivery as unconfirmed.

## Scope
Theme artwork only. Product photos should be imported into the WordPress media library from approved source data and associated by SKU. The present catalog importer creates categories and draft products; it does not yet import media or update existing products. No public write endpoint or extra hosting is needed for the theme artwork workflow.
