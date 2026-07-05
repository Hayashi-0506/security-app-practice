# security-app-practice

## 概要
COACHTECH 教材 Tutorial 10-6「Webセキュリティ ハンズオン」で作成した成果物です。
セキュリティを意識したお問い合わせフォームの作成

## 使用技術
- PHP 8.5.7
- Laravel 10.50.2 + Sail
- CSRF 保護（`@csrf`）、XSS 対策（Blade の自動エスケープ）

## 学んだこと
- CSRF、XSSの仕組み、それに対する対応を学んだ

## 動作確認
1. http://localhost/contactにアクセス
2. 入力欄に「<script>alert('XSS')</script>」を入力し、そのまま内容がされることを確認