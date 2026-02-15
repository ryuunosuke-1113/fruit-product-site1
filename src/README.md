# 🍎 フルーツ商品紹介サイト（Laravel × Docker）

Laravel と Docker Compose を用いて作成した、  
**フルーツ商品紹介サイト（閲覧画面 + 管理画面）** です。

IT事務・業務改善業務を想定し、  
「管理画面でのデータ操作」「検索・一覧性」「画像管理」を重視して実装しました。

---

## 🔎 概要

- フルーツ商品の **一覧・詳細表示（閲覧画面）**
- 管理者向け **商品管理画面（CRUD）**
- 商品名・産地による **検索機能**
- **ページネーション** による一覧性向上
- **画像アップロード／差し替え／削除**
- 通常画面 ↔ 管理画面 の切替ナビゲーション

---

## 🛠 使用技術

| カテゴリ | 技術 |
|------|------|
| フレームワーク | Laravel 12.x |
| 言語 | PHP 8.2 |
| フロントエンド | Blade / Tailwind CSS / Vite |
| データベース | MySQL |
| 開発環境 | Docker Compose（nginx / php-fpm / mysql） |

---

## 📷 画面イメージ

### 通常画面
- 商品一覧（カードUI）
- 商品詳細ページ
- 検索・ページネーション対応

### 管理画面
- 商品一覧（検索・ページネーション）
- 商品の追加・編集・削除
- 商品画像のアップロード管理

※ 画面キャプチャは `docs/` フォルダに配置予定

---

## ✨ 実装ポイント（アピール用）

- **業務システムを想定した管理画面設計**
  - CRUD 操作
  - 検索・ページネーションによる一覧性
- **画像管理の実装**
  - 未登録時は noimage 表示
  - 差し替え時は旧画像を自動削除
- **Docker環境構築**
  - ローカルで誰でも再現可能な開発環境
- **トラブルシューティング経験**
  - 権限エラー
  - Vite / Tailwind のビルド問題
  - Collection / paginate の違いによるエラー対応

---

## 🚀 環境構築手順

```bash
git clone https://github.com/ryuunosuke-1113/fruit-product-site1.git
cd fruit-product-site1
docker compose up -d

docker compose exec php sh -lc "composer install"
docker compose exec php sh -lc "php artisan key:generate"
docker compose exec php sh -lc "php artisan migrate --seed"
docker compose exec php sh -lc "php artisan storage:link"

docker compose exec php sh -lc "npm install"
docker compose exec php sh -lc "npm run build"
アクセス：

arduino
コードをコピーする
http://localhost:8087
🎯 制作目的
Laravel / Docker を用いた Webシステム理解の深化

IT事務・業務改善職で求められる

システム構成の理解

管理画面操作

データ管理・検索設計
を実践的に学ぶため

