# Local Admin and Template Registration

Use the repository-root `curl.sh` for CouchCMS administration requests. It targets the `GENESIS_URL` configured in the ignored repository-root `.env` and stores the CouchCMS session cookie in `.cookies/session.txt`. The `.cookies/` directory is ignored by Git and must remain local.

## Log In

1. Ensure `public/couch/config.php` contains working local database settings and CouchCMS has been installed.
2. Request the login page first so CouchCMS sets its cookie-check cookie:

   ```sh
   ./curl.sh couch/login.php --silent --output /dev/null
   ```

3. Log in with developer-provided local super-admin credentials. Do not add credentials to source files, skill files, or commits.

   ```sh
   ./curl.sh couch/login.php \
     --request POST \
     --data-urlencode "k_user_name=${GENESIS_ADMIN_USER:?Set GENESIS_ADMIN_USER}" \
     --data-urlencode "k_user_pwd=${GENESIS_ADMIN_PASSWORD:?Set GENESIS_ADMIN_PASSWORD}" \
     --data 'k_cookie_test=1' \
     --data 'k_user_remember[]=1' \
     --data 'k_login=1' \
     --silent \
     --output /dev/null
   ```

Every later `./curl.sh` request sends the saved session cookie automatically.

## Initial Local Super Admin

- CouchCMS installation creates the first Super Admin account. Provision its username, password, and email through the installer or approved local environment configuration; never record credentials in this skill, source-controlled files, or commits.
- For a developer-approved local account, authenticate using the environment-variable command above. The resulting session remains only in the ignored `.cookies/session.txt` cookie jar.
- Copy `.env.sample` to the ignored `.env`, set `GENESIS_URL`, `GENESIS_ADMIN_USER`, `GENESIS_ADMIN_PASSWORD`, and `GENESIS_ADMIN_EMAIL`, then run `./install.sh`. The URL must be the target application's full public base URL. The script installs CouchCMS only when its tables are absent; it leaves an existing installation unchanged.

- In this project, “super admin install CouchCMS” means registering that first Super Admin with the credentials sourced from `.env` at `GENESIS_URL`; it does not mean merely checking whether CouchCMS tables already exist.

## Register CouchCMS Templates

CouchCMS registers or updates a template only when a logged-in super admin requests its PHP file. After creating or changing `index.php` or a clonable template in `public/templates/`, request that file with `curl.sh` while the saved super-admin session is active:

```sh
./curl.sh index.php --silent --output /dev/null
./curl.sh templates/example.php --silent --output /dev/null
```

This registration request is an administrative CouchCMS operation, not a substitute for the developers' manual validation of the resulting behavior.

## End the Local Session

Remove the local cookie jar when the session is no longer needed:

```sh
rm -f .cookies/session.txt
```
