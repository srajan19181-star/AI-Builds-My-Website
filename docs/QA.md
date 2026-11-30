# Acceptance checklist

- [ ] Fresh Docker build and MySQL migrations succeed.
- [ ] Register, sign out and sign back in.
- [ ] Upload samples/cafe-test.pdf, check actual extracted text and menu.
- [ ] Supply a real authorized business name/city and run Gemini grounded search; review returned source links.
- [ ] Test two similar business names and select only the intended entity's facts.
- [ ] Test conflicting phone numbers/hours; confirm or omit uncertain values.
- [ ] Test blocked social URL, invalid URL, private IP URL and missing key.
- [ ] Test scanned PDF and uploaded JPEG/PNG; approve only authorized images.
- [ ] Generate using live Gemini; test invalid key and quota failures.
- [ ] Change theme, heading, selected facts, photo and section order; confirm autosave survives refresh.
- [ ] Correct a fact, ensure all draft references reflect it and published snapshot does not change until republish.
- [ ] Regenerate one section and reject/accept; ensure others unchanged.
- [ ] Publish, open URL in an incognito session, unpublish and verify 404.
- [ ] Submit an enquiry; view it as owner, check another account cannot access it.
- [ ] Check private assets and cross-account route access.
- [ ] Check light/dark at 390, 768, 1366 and 1920px; keyboard controls, contrast, console errors.
- [ ] Run PHPUnit with isolated test database; record actual output.
- [ ] Deploy to HTTPS host, test real public URL from another network, record two-real-business demo.
