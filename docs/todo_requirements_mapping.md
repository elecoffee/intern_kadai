# 五目ToDo 実装メモ

設計書「五目ToDo_要件定義・設計.xlsx」に合わせて、FuelPHP アプリとして Todo 機能を追加しました。

## Docker 起動

```bash
cd docker
docker compose up -d --build
```

初回起動時に `todo_app` データベースへ `users`、`tasks`、`daily_records` テーブルが作成されます。

- `http://localhost/register` 新規登録
- `http://localhost/login` ログイン
- `http://localhost/tasks` ToDo とカレンダー

## 対応した要件

- ユーザー新規登録、ログイン、ログアウト
- セッションによるログイン管理、Cookie による最終ログインメール保持
- ToDo の登録、一覧、編集、削除、完了チェック
- 月別カレンダー表示、前月・翌月移動
- 日付クリックによる非同期 ToDo 読み込み
- 全 ToDo 達成日のカレンダー塗りつぶし
- 達成日 +10、月内で横5連続ごとに +10 のスコア計算
- 総獲得スコア、継続日数の表示
- FuelPHP の before メソッド、DB クラス、ネームスペース付きサービスクラスの使用

## 主な追加ファイル

- `fuel/app/classes/controller/auth.php`
- `fuel/app/classes/controller/tasks.php`
- `fuel/app/classes/model/user.php`
- `fuel/app/classes/model/task.php`
- `fuel/app/classes/model/dailyrecord.php`
- `fuel/app/classes/todo/service/gomoku.php`
- `fuel/app/views/tasks/index.php`
- `public/assets/js/gomoku-todo.js`
- `docker/db/init/001_todo_schema.sql`
