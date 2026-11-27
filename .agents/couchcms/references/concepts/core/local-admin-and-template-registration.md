# Local Admin and Template Registration

Source the trusted, Git-ignored repository-root `.env` for `COUCH_URL` (the site's base URL), `COUCH_USER`, `COUCH_PASS`, and `COUCH_EMAIL`. Keep credentials and session cookies local; never print or commit them. Confirm the URL is the intended development site before administrative actions.

## Log In

Once CouchCMS is installed and the super-admin account exists, request the login page to obtain the cookie-check cookie, then submit the login form. Use the same Git-ignored cookie jar for later requests:

```sh
source .env
mkdir -p .cookies
curl -sS -c .cookies/session.txt -b .cookies/session.txt \
  "${COUCH_URL%/}/couch/login.php" -o /dev/null
curl -sS -c .cookies/session.txt -b .cookies/session.txt \
  --data-urlencode "k_user_name=${COUCH_USER:?Set COUCH_USER}" \
  --data-urlencode "k_user_pwd=${COUCH_PASS:?Set COUCH_PASS}" \
  --data 'k_cookie_test=1' \
  --data 'k_user_remember[]=1' \
  --data 'k_login=1' \
  "${COUCH_URL%/}/couch/login.php" -o /dev/null
```

Check that authentication succeeded before assuming subsequent requests are administrative requests. The initial super-admin account must be provisioned through the CouchCMS installer or another approved local process; `COUCH_EMAIL` is available for that setup.

## Register Templates

A logged-in super admin can register or update a CouchCMS template by requesting its PHP file. For example:

```sh
curl -sS -b .cookies/session.txt "${COUCH_URL%/}/index.php" -o /dev/null
```

Registration is an administrative operation, not a substitute for manual validation. Remove the local cookie jar when the session is no longer needed.
