# 医療機器 点検・保守記録アプリ
 
放射線部門の装置（CT・MRI・一般撮影など）の**始業点検**と**保守・修理の記録**を、紙の点検表の代わりにWebで管理するアプリ。
放射線技師としての現場経験をもとに、現場に近い始業点検の流れに合わせて設計。
紙の点検表では、異常があっても他のスタッフにすぐ伝わらない場合がある、過去の記録を探しにくい、月ごとの集計に手間がかかる、といった課題がある。
このアプリでは、点検結果をその場で判定・共有し、履歴の検索や月ごとの点検表の出力まで、ひとつの画面で行えるように設計。さらに、点検結果と備考をAIが読んで重要度を参考判定し、見落としやすい異常に気付きやすくする。
 
---
 
## デモ
 
**URL：** 
https://equipment-inspection-production.up.railway.app
 
| 権限 | メールアドレス | パスワード |
|---|---|---|
| 管理者 | admin@example.com | password |
| スタッフ | staff@example.com | password |
 
- 装置・点検記録・保守記録はすべて架空のデモデータである。
- デモデータは予告なくリセットすることがある。
- AI参考判定はGemini APIの無料枠を使っているため、混み合っているときは「未判定」になることがある。
 
---
 
## スクリーンショット
 
| ダッシュボード | 点検の入力 |
|---|---|
| ![ダッシュボード](docs/images/dashboard.png) | ![点検の入力](docs/images/inspection-input.png) |
 
| AI参考判定 | 月の点検表（PDF） |
|---|---|
| ![AI参考判定](docs/images/ai-judgement.png) | ![月の点検表](docs/images/monthly-pdf.png) |
 
---
 
## 主な機能
 
### スタッフ・管理者 共通
 
- **今日の点検**：使用中の装置の一覧から、未実施の装置を選んで点検を入力
- **点検の入力**：チェック式（OK／NG）と数値式（室温、CT値など）に対応。数値は基準範囲から自動でOK／NGを判定。NGがあるときは備考の入力を必須にしている。スマホで開いても押しやすい画面。
- **ダッシュボード**：今日の点検済み・未実施・異常ありの台数と、異常が出た項目・担当者・備考を一覧表示
- **AI参考判定（Gemini API）**
  - 点検結果をもとに「正常／要観察／要対応」の参考判定を表示。
  - 詳細画面では、要観察・要対応を色つきの大きなパネルで表示し、次にすべきことを案内
- **判定の変更**：担当者がAIの判定を変更可能。変更の理由は対応記録に自動で残る
- **対応記録**：要観察・要対応の点検について、その後の対応（メーカーへの連絡など）を記入者・日時つきで時系列に記録
- **点検履歴**：期間・装置・結果で検索、1件ごとの詳細表示
- **CSV出力**：検索した条件のまま点検履歴を書き出し（Excelで文字化けしない形式）
- **月の点検表（PDF）**：装置と月を選ぶと、紙の点検表と同じ形（日付×点検項目、確認者欄つき）のPDFを出力
- **保守記録**：定期保守・故障・修理の記録。編集できるのは記録した本人と管理者のみ
 
### 管理者のみ
 
- **装置管理**：装置の登録・編集（モダリティはDICOMのモダリティコードで管理）
- **点検項目の設定**：装置ごとに項目・種類・基準範囲・表示順を設定
- **ユーザー管理**：スタッフの追加、権限の変更、アカウントの無効化
 
---
 
## 使用技術
 
| 分類 | 技術 |
|---|---|
| バックエンド | PHP 8.4 / Laravel 13 |
| 認証 | Laravel Fortify |
| フロントエンド | Blade / Tailwind CSS 4 / Vite |
| データベース | MySQL 8 |
| PDF出力 | barryvdh/laravel-dompdf ＋ Noto Sans JP |
| AI | Gemini API（Laravel の HTTP クライアントから REST で呼び出し） |
| 開発環境 | Laravel Sail（Docker）/ WSL2 |
| 公開環境 | Railway |
 
---
 
## テーブル設計
 
```mermaid
erDiagram
  USERS ||--o{ INSPECTIONS : "点検する"
  USERS ||--o{ MAINTENANCE_RECORDS : "記録する"
  USERS ||--o{ INSPECTION_FOLLOW_UPS : "対応を記入する"
  EQUIPMENT ||--o{ CHECK_ITEMS : "項目を持つ"
  EQUIPMENT ||--o{ INSPECTIONS : "点検される"
  EQUIPMENT ||--o{ MAINTENANCE_RECORDS : "保守される"
  INSPECTIONS ||--|{ INSPECTION_RESULTS : "結果を持つ"
  INSPECTIONS ||--o{ INSPECTION_FOLLOW_UPS : "対応を記録する"
  CHECK_ITEMS ||--o{ INSPECTION_RESULTS : "回答される"
 
  USERS {
    bigint id PK
    string name
    string email
    string role "admin / staff"
    boolean is_active
  }
  EQUIPMENT {
    bigint id PK
    string name
    string modality "CT / MR / DX / RF / MG / US"
    string location
    string manufacturer
    string model_number
    boolean is_active
  }
  CHECK_ITEMS {
    bigint id PK
    bigint equipment_id FK
    string label
    string input_type "check / number"
    decimal min_value
    decimal max_value
    string unit
    int sort_order
    boolean is_active
  }
  INSPECTIONS {
    bigint id PK
    bigint equipment_id FK
    bigint user_id FK
    date inspected_on
    boolean is_ok
    text note
    string ai_severity "AIの判定（正常 / 要観察 / 要対応 / 未判定）"
    string ai_summary "AIの要約"
    string final_severity "担当者が変更した判定"
    bigint severity_changed_by FK
    timestamp severity_changed_at
  }
  INSPECTION_RESULTS {
    bigint id PK
    bigint inspection_id FK
    bigint check_item_id FK
    string value
    boolean is_ok
  }
  INSPECTION_FOLLOW_UPS {
    bigint id PK
    bigint inspection_id FK
    bigint user_id FK
    text body
    timestamp created_at "記入した日時"
  }
  MAINTENANCE_RECORDS {
    bigint id PK
    bigint equipment_id FK
    bigint user_id FK
    date performed_on
    string kind "periodic / failure / repair"
    string vendor
    text description
  }
```
 
| テーブル | 紙の書類で言うと | 役目 |
|---|---|---|
| users | 職員名簿 | ログインするユーザーと権限 |
| equipment | 装置台帳 | 点検の対象になる装置 |
| check_items | 点検表のひな形 | 装置ごとに、毎朝何をチェックするか |
| inspections | 記入済み点検表の上の欄 | いつ・誰が・どの装置を点検し、全体の結果とAI・担当者の判定がどうだったか |
| inspection_results | 記入済み点検表の各行 | 項目ごとの入力値と判定 |
| inspection_follow_ups | 点検表の余白に書く対応メモ | 判定の変更や、その後に行った対応の記録（追記のみ） |
| maintenance_records | 保守・修理の記録簿 | 定期保守・故障・修理の履歴 |
 
---
 
## 設計で工夫した点
 
### 1. 点検項目を変えても、過去の記録が残る
点検項目の「ひな形（`check_items`）」と「記入済みの結果（`inspection_results`）」をテーブルで分けている。項目を後から追加・変更・使用停止にしても、過去の点検の内容はそのまま確認できる。月の点検表PDFも、その月に記録がある項目は、使用停止でも表示される。
 
### 2. 記録を消さない
装置・点検項目・ユーザーは削除せず、「使用停止／無効」にする方式を採用。退職したスタッフや入れ替えた装置の過去の記録も、そのまま残る。無効にしたユーザーはログイン不可。
 
### 3. データの整合性を守る
- **1台につき1日1回**：データベースのユニーク制約で、同じ装置・同じ日の点検の二重登録を防止。2人が同時に保存した場合も、エラー画面ではなく案内のメッセージを表示
- **トランザクション**：点検（1件）と項目ごとの結果（複数件）を、まとめて保存するか、まとめて取り消すかのどちらかにしている。
 
### 4. 権限を画面とサーバーの両方で守る
- 管理者だけの画面は、メニューを隠すだけでなく、ルートでもGateで制限（スタッフがURLを直接開いても403）
- 保守記録の編集はPolicyで「記録した本人か管理者」に限定
- 管理者が自分自身を無効化・降格できないようにし、管理者がいなくなる事故を防いでいる
 
### 5. 判定のルールを1か所にまとめる
- 「この入力値はOKか」の判定を `CheckItem` モデルのメソッドにまとめ、入力チェック・保存処理・デモデータの作成のすべてで同じルールを使用。
- 「正常／要観察／要対応」の選択肢は `Inspection::SEVERITIES` に定義し、AIの返答のチェックと判定変更のプルダウンの両方で使用している。
 
### 6. 日本の医療現場で使いやすく
- モダリティはDICOMのモダリティコード（CT、MR、DXなど）で管理
- CSVはBOM付きのUTF-8で、Excelで開いても文字化けしない
- 月の点検表は、紙の点検表と同じ「日付が縦に並ぶ形」で、確認者の押印欄つき
 
### 7. AIは「参考判定」にとどめる
点検を保存すると、点検項目の結果（OK／NG）と備考をGemini APIに送り、「正常／要観察／要対応」の参考判定と50文字以内の要約を表示。AIの判定はあくまで参考とし、最終的な判断は担当者が行う設計。
 
#### 現場の知見を判定基準に反映
AIに渡すプロンプトには、放射線技師としての経験をもとにした判定基準を導入。
 
- 患者や職員の安全（不要な被ばく、火傷、転倒など）や、検査・撮影の品質に関わる異常は「要対応」
- 例：照射野ランプの不点灯は、撮影ができても照射野を正しく絞れず被ばく低減ができないため「要対応」（特に小児や若い女性の撮影では影響が大きい）
- 「撮影は可能」と書かれていても、安全や被ばくに関わる場合は「要対応」とする
- 判断に迷う場合は、安全側（重いほう）に判定
 
#### 担当者が判定を変更できる（AIの判定は残す）
- AIの判定（`ai_severity`）は上書きせず、担当者の判定は別のカラム（`final_severity`）に保存しています。画面には「AI判定：要対応 → 担当者判定：要観察（変更者・日時）」と表示します
- 判定を変更するときは理由の入力を必須にし、理由は対応記録に自動で追記される
- AIと担当者の判定を両方残しているので、将来「AIの判定がどれだけ現場の判断と一致していたか」を集計し、判定基準の改善に向けて参考にする
 
#### 対応記録は「追記のみ」
要観察・要対応の点検について、その後の対応（メーカーへの連絡など）を記入者・日時つきで時系列に記録。保守の記録として後から書き換えられないよう、**編集・削除はできない設計**にしている（コントローラーに `store` のみを用意）。訂正は「訂正：〜」と追記して行う。
 
記録する時刻は「記入した日時」の1つに。「連絡した時刻」「メーカーの返答」「修理予定日」などを項目として増やすと画面の情報量が増えるため、内容は自由記述の追記で残す。
 
#### AIが止まっても、点検の記録は止めない
- AIの呼び出しはトランザクションの**外**で行い、点検の保存を優先（AIの応答を待つ間、データベースをロックしない）
- 通信エラーやタイムアウトのときは「未判定」として、点検の保存はそのまま続けます
- AIの返答はJSON形式に固定し、想定外の値（例：「やや注意」）が返ってきた場合は保存しない
- 全項目がOKで備考もない場合は、AIを呼ばずに「正常」とし、APIの呼び出し回数を節約
 
#### 応答速度の改善
開発中、AI判定がすべて「未判定」になる問題がありました。点検記録の `created_at` と `updated_at` の差がどれも約15秒だったことから、タイムアウト（15秒）を疑い、ログで `cURL error 28: Operation timed out` を確認。
 
タイムアウトを延ばしても60秒を超えるケースがあったため、AIの思考レベルを下げる設定（`thinkingLevel: low`）を追加。3択の分類と短い要約に深い推論は不要と判断したためで、応答は**60秒超から2〜3秒**に短縮。
 
#### 送るデータへの配慮
AIに送るのは装置の点検結果と備考のみで、患者情報は扱わない。また、APIキーは `.env` で管理し、リポジトリには含めていない。なお、Gemini APIの無料枠では送信内容がサービス改善に使われるため、実際の医療機関で運用する場合は有料枠の利用を前提とする。
---
 
## ローカル環境の構築
 
Docker と WSL2（Windowsの場合）が必要です。
 
```bash
git clone https://github.com/masa376/equipment-inspection.git
cd equipment-inspection
 
# Sailを使えるようにするため、Dockerで composer install を実行
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    laravelsail/php84-composer:latest \
    composer install --ignore-platform-reqs
 
cp .env.example .env
# .env の GEMINI_API_KEY に、Google AI Studio で発行したAPIキーを設定
# （設定しなくてもアプリは動くが、その場合AI参考判定は「未判定」となる）
 
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate --seed
./vendor/bin/sail npm install
./vendor/bin/sail npm run dev
```
 
http://localhost を開き、デモと同じアカウントでログイン可能。
 
---
 
## 今後の改善予定
 
- 未実施の点検をメールやチャットで通知する
- 主任による点検記録の確認（承認）フロー
- 保守記録への写真・ファイルの添付
- 自動テスト（Feature テスト）の追加
- 要観察・要対応の点検に「対応完了」の状態を持たせ、一覧で「未対応のもの」を絞り込めるようにする
- AIの判定と担当者の判定の一致率を集計し、判定基準（プロンプト）の改善に活かす
 
---
 
## 作成者
 
**とくます まさき**（GitHub：[masa376](https://github.com/masa376)）
 
クリニックの透析室での勤務病院での放射線技師を経験しています。
医療現場の知識と、Laravelを中心とした開発スキルを組み合わせ、現場の業務を改善するシステム開発を目指しています。