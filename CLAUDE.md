# laravel-nepali-money

Format NPR amounts: lakh/crore grouping, Devanagari digits, amount in words.

## Rules
- src/Support has NO Laravel/Illuminate imports.
- Never use floats for money. Parse input (int|string) into integer paisa.
- Every public method has Pest tests. Write the tests first.
- Before finishing a task run: composer test && composer analyse && composer format
- Keep the public API small. Ask before adding new public methods.
- Update CHANGELOG.md under "Unreleased" for every user-facing change.