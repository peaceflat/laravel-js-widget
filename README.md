# Laravel JS Widget Demo（簡易EC）

Laravelの簡易ECサイトと、外部サイトに埋め込める検索ウィジェットのデモです。

## デモの構成

- 本体サイト（EC風UI）: `http://localhost:8080/demo`
- 外部サイト（検索UIのみ）: `http://localhost:8081`

## 使い方（閲覧方法）

1. コンテナ起動
   ```sh
   docker compose up --build -d
   ```
2. 本体サイトを開く: `http://localhost:8080/demo`
3. 外部サイトを開く: `http://localhost:8081`

## 別環境でのデモ閲覧手順

新しいPCや別環境でデモを閲覧する場合は、以下の手順でセットアップしてください。

1. Dockerのインストール
   - Docker Desktop（macOS/Windows）または Docker Engine（Linux）を用意
2. リポジトリ取得
   ```sh
   git clone https://github.com/peaceflat/laravel-js-widget.git
   cd laravel-js-widget
   ```
3. コンテナ起動
   ```sh
   docker compose up --build -d
   ```
4. ブラウザで閲覧
   - 本体サイト: `http://localhost:8080/demo`
   - 外部サイト: `http://localhost:8081`

## 動作仕様

- ウィジェットは本体サイトの `/widget.js` から配信されます。
- ウィジェットは `/api/products` を叩き、`q` クエリで商品検索します。
- DBはSQLite（`database/database.sqlite`）を使用します。
- コンテナ起動時に migration と seeding を自動実行します。
- 商品データはデモ用の固定データです。
- ウィジェットAPIのレスポンスには CORS を許可しています。

## seed/ を編集した場合

`seed/` 配下を編集した場合、次のコマンドで本体へ同期します。

```sh
./scripts/sync-seed.sh
```

## よくある確認

- 本体サイトが更新されない場合は強制リロードしてください。
- 反映が見えない場合は `./scripts/sync-seed.sh` を実行してください。
