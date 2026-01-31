# 商品お気に入り管理

買い物で気に入った商品を登録し、商品ごとに複数店舗候補を登録、店舗ごとに価格履歴を手動で記録・閲覧できるWebアプリです。

- **技術スタック**: Laravel 11 + Laravel Breeze（Blade）+ MySQL + Tailwind CSS + Leaflet（OpenStreetMap）
- **認証**: ユーザー登録・ログイン・ログアウト（データはユーザーごとに完全分離）
- **削除**: 論理削除（SoftDeletes）を採用（categories / favorites / shops / price_histories）

---

## セットアップ手順

### 1. 必要環境

- PHP 8.2+
- Composer
- MySQL 8.0+
- Node.js 18+（任意・Tailwind は CDN で読み込んでいるため必須ではない）

### 2. リポジトリのクローン後

```bash
cd shopping-app
```

### 3. 依存関係のインストール

```bash
composer install
```

### 4. 環境設定

```bash
cp .env.example .env
php artisan key:generate
```

`.env` を開き、データベース接続を設定してください。

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=shopping_app
DB_USERNAME=root
DB_PASSWORD=あなたのパスワード
```

MySQL でデータベースを作成します。

```sql
CREATE DATABASE shopping_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. マイグレーション

```bash
php artisan migrate
```

### 6. ページネーション（任意）

一覧のページネーション表示でエラーになる場合は、Tailwind 用のビューを公開してください。

```bash
php artisan vendor:publish --tag=laravel-pagination
```

### 7. ストレージ（任意）

セッション・キャッシュ・ログ用にストレージディレクトリが必要です。初回アクセス時に自動作成されない場合は以下を実行してください。

```bash
mkdir -p storage/framework/{sessions,views,cache}
mkdir -p storage/logs
mkdir -p bootstrap/cache
chmod -R 775 storage bootstrap/cache
```

### 8. 開発サーバー起動

```bash
php artisan serve
```

ブラウザで **http://localhost:8000** を開きます。

---

## 動作確認（主なURL）

| URL | 説明 |
|-----|------|
| `/login` | ログイン |
| `/register` | 新規登録 |
| `/dashboard` | ログイン後 → お気に入り一覧へリダイレクト |
| `/favorites` | お気に入り商品一覧 |
| `/favorites/create` | お気に入り商品の追加 |
| `/favorites/{id}` | 商品詳細（紐づく店舗・最新価格表示） |
| `/favorites/{id}/edit` | お気に入り商品の編集 |
| `/categories` | カテゴリ一覧 |
| `/categories/create` | カテゴリ追加 |
| `/favorites/{favorite}/shops/create` | 店舗登録（地図で緯度・経度選択） |
| `/favorites/{favorite}/shops/{shop}/edit` | 店舗編集（地図あり） |
| `/shops/{shop}/prices` | 価格履歴一覧 |
| `/shops/{shop}/prices/create` | 価格履歴の追加 |

- 未ログインで上記（ログイン・登録以外）にアクセスするとログイン画面へリダイレクトされます。
- データはユーザー単位で分離されており、他ユーザーのデータは表示・操作できません。

---

## 主な機能

1. **カテゴリ管理**  
   ユーザーごとのカテゴリを登録・編集・削除（論理削除）。

2. **お気に入り商品**  
   商品名とカテゴリを登録。一覧で商品名・カテゴリ・登録日を表示。

3. **店舗**  
   お気に入り商品に複数店舗を紐付け。店舗名・URL・緯度・経度（Leaflet 地図クリックで入力）を登録・編集。

4. **価格履歴**  
   店舗ごとに価格と記録日時を手動で追加。一覧は記録日時降順。商品詳細では各店舗の「最新価格」を表示。

---

## 注意事項

- 地図は **Leaflet + OpenStreetMap** を使用しています（Google API は使用しません）。
- 論理削除のため、削除したデータは一覧に表示されませんが DB 上には残ります。
- 本番環境では `.env` の `APP_DEBUG=false`、`APP_ENV=production` にし、HTTPS を利用してください。

---

## GitHub に公開する際の注意

**次のものはリポジトリに含めないでください。**

- **`.env`** … 環境変数（DB パスワード・APP_KEY など）が含まれるため、Git に push しないでください。`.env.example` のみ共有し、各自で `cp .env.example .env` して設定してください。
- **DB ダンプ（`.sql` ファイル）** … 本番や開発用のデータをそのまま公開しないでください。必要ならマイグレーションとシーダーのみ共有してください。
- **API キー・秘密情報の直書き** … コード内に API キーやパスワードを書かず、`.env` の環境変数で読み込んでください。
