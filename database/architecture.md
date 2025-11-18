# Архитектура базы данных

## Основные таблицы

### users
- id
- name
- email
- email_verified_at
- password
- phone
- avatar
- language (ru/en/kz)
- remember_token
- created_at, updated_at

### roles
- id
- name (admin, moderator, franchisor, user)
- guard_name
- created_at, updated_at

### model_has_roles
- role_id
- model_type
- model_id

### franchises
- id
- user_id (франчайзер)
- title
- slug
- description
- short_description
- logo
- images (JSON)
- investment_min
- investment_max
- payback_period
- profit_percentage
- category_id
- niche_id
- level (gold/silver/econom/catalog)
- status (draft/pending/approved/rejected)
- is_verified_scaleup (фиолетовая звезда)
- is_developed_scaleup (красный круг)
- views_count
- likes_count
- applications_count
- clicks_count
- price
- recommended (оплаченная позиция)
- created_at, updated_at

### categories
- id
- name_ru, name_en, name_kz
- slug
- icon
- sort_order
- created_at, updated_at

### niches
- id
- name_ru, name_en, name_kz
- slug
- category_id
- created_at, updated_at

### franchise_documents
- id
- franchise_id
- name
- file_path
- file_type
- created_at, updated_at

### franchise_applications
- id
- franchise_id
- user_id (инвестор)
- name
- phone
- email
- message
- status (pending/approved/rejected)
- created_at, updated_at

### franchise_likes
- id
- franchise_id
- user_id
- created_at, updated_at

### franchise_views
- id
- franchise_id
- user_id (nullable)
- ip_address
- user_agent
- created_at

### franchise_clicks
- id
- franchise_id
- user_id (nullable)
- ip_address
- click_type (phone/email/website)
- created_at

### franchise_questions
- id
- franchise_id
- user_id
- question
- answer (nullable)
- answered_by (nullable)
- answered_at (nullable)
- created_at, updated_at

### banners
- id
- position (top/center/side/footer)
- title
- image
- link
- is_active
- start_date
- end_date
- clicks_count
- sort_order
- created_at, updated_at

### service_packages
- id
- name_ru, name_en, name_kz
- description_ru, description_en, description_kz
- price
- duration_days
- features (JSON)
- is_active
- created_at, updated_at

### franchise_services
- id
- franchise_id
- service_package_id
- purchased_at
- expires_at
- status (active/expired)
- created_at, updated_at

### notifications
- id
- user_id
- type
- title
- message
- data (JSON)
- read_at (nullable)
- created_at, updated_at

### price_history
- id
- franchise_id
- old_price
- new_price
- changed_at
- created_at

### support_requests
- id
- user_id
- subject
- message
- status (open/in_progress/closed)
- assigned_to (nullable)
- created_at, updated_at

### ai_chat_messages
- id
- user_id
- message
- response
- context (JSON)
- created_at, updated_at

## Связи

- users -> roles (many-to-many через model_has_roles)
- users -> franchises (one-to-many, франчайзер)
- users -> franchise_applications (one-to-many, инвестор)
- users -> franchise_likes (one-to-many)
- franchises -> category (many-to-one)
- franchises -> niche (many-to-one)
- franchises -> franchise_documents (one-to-many)
- franchises -> franchise_applications (one-to-many)
- franchises -> franchise_likes (one-to-many)
- franchises -> franchise_views (one-to-many)
- franchises -> franchise_clicks (one-to-many)
- franchises -> franchise_questions (one-to-many)
- franchises -> franchise_services (one-to-many)
- franchises -> price_history (one-to-many)
- service_packages -> franchise_services (one-to-many)

