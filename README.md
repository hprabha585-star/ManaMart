Mana Mart | Single-shop trial

For a quick test open docs/index.html from GitHub.zip in Chrome. It uses this browser's local storage only. File storage and microphone access may be restricted. For reliable microphone permissions use HTTPS.

MilesWeb mPanel (menu names may vary)
1. Check your domain has HTTPS, PHP 8.2+ and PDO MySQL. Create a dedicated MySQL database and a user with permissions on that database. Record the full database name, username, host and password privately.
2. Extract MilesWeb.zip locally. In config.php replace the five quoted values with the host, database name, database username, database password and a separate random shop password of at least 14 characters. Escape any single quote or backslash in PHP strings with a backslash. Never share this file.
3. In File Manager create a new empty mart folder inside your domain's document root (often public_html). Upload index.html, api.php and config.php there. Do not upload backups or the archive. Require HTTPS and ensure PHP executes on the server.
4. Visit https://your-domain.example/mart/ using your actual domain and sign in. First login creates the table and sample stock. Use Manage products to change sample names, aliases, prices and stock. Refresh and sign in again to see another device's latest changes. If a save fails, check sales history before retrying.
5. Select Telugu or English, tap Speak and allow the microphone. Your browser may send audio to its speech provider. Telugu voice output depends on installed voices. Use Run for typed commands. Try Sugar 2 kg, idly ravva 1 kg, coffee 2 packets. Verify ₹240 and confirm once. Search sugar and check 23 kg remains. Try షుగర్ ఎంత ఉంది?
6. Trial only. Use sample data. One trusted operator, one shared state stored in MySQL. The client supplies totals and stock. Before commercial use implement server-side sale validation, separate shop accounts and access controls, login rate limits, backups, returns, audit records and applicable invoice/tax requirements.


GitHub
Extract GitHub.zip and upload its contents to the root of a new repository. Keep the source private if you plan to sell it. Never upload config.php or database exports. The server folder contains the PHP app. For a fresh MilesWeb deployment from source, copy config.example.php to config.php privately and follow the instructions above.

Optional GitHub Pages demo
If Pages is available for your repository, choose Settings > Pages > Deploy from a branch > main > /docs > Save. Only the static demo is published from docs. Assume visitors can see the demo. Each browser keeps separate sample data and cannot access your MilesWeb database. PHP requires MilesWeb. After changing server/index.html, regenerate docs/index.html by replacing the demo condition with true.
"# ManaMart" 
