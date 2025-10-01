<p align="center">
    <a href="https://github.com/yiisoft" target="_blank">
        <img src="https://avatars0.githubusercontent.com/u/993323" height="100px">
    </a>
    <h1 align="center">Тестовое задание РНР Developer (YII)</h1>
    <br>
</p>

Установка

```shell
cp .env.dist .env
cp app/var/www/.env.dist app/var/www/.env

make up
make install
```

Создание токена

```shell
./yii token/create
```

Примеры запросов тут: app/var/www/modules/Track/http/default.http