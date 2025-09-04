# Reproducer problem for dama + paratest + db access in data providers

```bash
# install project
git clone https://github.com/nikophil/reproducer-paratest-dama.git
cd reproducer-paratest-dama
composer install

# create database / load fixtures
bin/console foundry:load-fixtures -e test -n

# run tests

## with PHPUnit - ✅
## will create file var/debug/debug_phpunit.log
vendor/bin/phpunit

## with paratest - 💥
## will create files var/debug/debug_paratest_*.log
vendor/bin/phpunit
```
