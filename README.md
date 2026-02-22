Panduan meng-install
Spec project Laravel ver 6.* || PHP 7.3 || MySQL ver 5.7 || cdn Bootstrap ver 4
export sql berada di folder database/database.sql

- composer i
- npm i
- php artisan key:generate
- php artisan migrate db:seed




====== akun credentials dummy
untuk web session: 
- username = admin 
- password = 123
untuk token api:
- email = admin@email.com,
password = 123456


====== untuk adjustment
- pada endpoint /api/mobile/student saya diminta untuk response data dari student dan class, namun pada json class nya terdapat "title" yang saya asumsikan adalah "name" atau "nama_kelas" di table class dan user harus menginputkan manual ketika ingin membuat data master class.
- Jika create page memiliki 2 tab maka asumsikan pada page edit/update harus sesuai dengan apa yang di create page.
