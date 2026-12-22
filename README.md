### How to init the project :
- git clone
- Create an .env.local (cp .env .env.local)
  - ```DATABASE_URL="postgresql://minimaxi:password@postgres:5432/minimaxi?serverVersion=17&charset=utf8"```
- ```make up-build``` (the first time and after a pull that changes the Dockerfile, then ```make up```)
  - the first start installs the Composer dependencies and runs the migrations: ```docker compose logs -f php``` to follow it, until "PHP app ready!"
- ```make composer install``` (after each pull)
  - go on http://localhost:8080/ if you want to use adminer
    - server : postgres
    - username : minimaxi
    - password : password
- ```make migrate``` (after a pull that adds migrations)
- ```make fixtures``` (to load the fixtures)
- ```make npm ci``` (after each pull)
- ```make npm run watch``` (when you work)
- ```make npm run build``` (in prod)
- ```make test``` (recreates the test database with the fixtures, then runs PHPUnit)
- go to https://localhost (accept the local certificate)
- Enjoy ! (and hard work 😎)


### Tips for any problem :
- ```make symfony d:d:c``` (to create the database)
- Port already used ? ```HTTP_PORT=8000 HTTPS_PORT=8443 HTTP3_PORT=8443 ADMINER_PORT=8081 POSTGRES_HOST_PORT=5433 make up``` then go to https://localhost:8443
- Something else ? Dm me !

---
Comptes de tests :

- Client:
  - mail : client@client.fr
  - password : client
 
- Admin:
  - mail : admin@admin.fr
  - password : admin
 
---

- If you want to add some task, don't hesitate !
