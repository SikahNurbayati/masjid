# Class Diagram — Sistem Informasi Masjid Jami Arrahmah

Dokumen ini siap digunakan pada subbab **Class Diagram** skripsi. Berisi teks pengantar, diagram PlantUML, dan penjelasan relasi antar kelas domain.

---

## 1. Teks pengantar (contoh untuk skripsi)

> Class diagram pada penelitian ini memodelkan struktur data dan relasi antar entitas utama pada Sistem Informasi Masjid Jami Arrahmah. Diagram dibatasi pada kelas domain yang benar-benar digunakan dalam aplikasi, meliputi modul autentikasi panel admin (termasuk peran Panitia Pembangunan), manajemen konten website (CMS), transaksi donasi dan pengeluaran (dengan pemisahan scope keuangan umum dan pembangunan), serta notifikasi push. Tabel infrastruktur Laravel (misalnya `sessions`, `jobs`, `cache`) tidak dimodelkan karena bukan bagian dari kebutuhan fungsional sistem. Konten beranda yang awalnya disimpan pada satu tabel terpusat telah direfaktor menjadi beberapa kelas section agar struktur data lebih modular; oleh karena itu class diagram menggunakan kelas `HomeHero`, `HomeAbout`, dan section beranda lainnya, bukan tabel legacy `home_page_contents`. Grid kegiatan dan agenda terdekat pada beranda tidak lagi diinput manual melalui CMS beranda, melainkan diintegrasikan dari `ActivitiesPageContent` (atribut JSON `routine_programs` dan `holiday_events` dengan flag `show_on_homepage`); relasi integrasi ini ditampilkan pada Gambar 4.5. Token FCM disimpan pada tabel `fcm_tokens` (bukan kolom `fcm_token` pada `users`). Pengeluaran operasional dan pembangunan dibedakan melalui atribut `scope` pada kelas `Expense`; donasi pembangunan difilter melalui `category = construction` pada kelas `Donation`.

---

## 2. Diagram ringkas (overview — opsional)

Diagram overview tanpa atribut lengkap. **Untuk lampiran skripsi format B5 portrait, gunakan diagram per modul pada bagian 4** (Gambar 4.1–4.5) yang sudah memuat atribut dan relasi terkini.

```plantuml
@startuml ClassDiagram-Overview
skinparam classAttributeIconSize 0
skinparam packageStyle rectangle
skinparam shadowing false
left to right direction

package "Autentikasi & Notifikasi" #E8F4FD {
  class User
  class FcmToken
  class PushNotification
  class NotificationSetting
}

package "Transaksi Publik" #E8FDE8 {
  class Donation
  class Expense
  class ContactMessage
}

package "CMS Global" #FFF8E8 {
  class SiteSettings
  class ProfilePageContent
  class ActivitiesPageContent
  class DonationPageContent
}

package "CMS Beranda" #FDE8F4 {
  class HomeHero
  class HomeAbout
  class HomeOfficerRoster
  class HomePageMedia
  class HomeConstructionHighlight
  class HomeDonationPitch
  class HomeActivitySection
  class HomeActivityItem
  class HomeSupportSection
  class HomeSupportCard
  class HomeEventSection
  class HomeUpcomingEvent
}

User "1" --> "0..*" FcmToken : memiliki
User "1" --> "0..*" PushNotification : membuat

HomeActivitySection "1" --> "0..*" HomeActivityItem : berisi
HomeSupportSection "1" --> "0..*" HomeSupportCard : berisi
HomeEventSection "1" --> "0..*" HomeUpcomingEvent : berisi

@enduml
```

---

## 3. Diagram detail lengkap

Salin blok di bawah ke [PlantUML Online](https://www.plantuml.com/plantuml/uml) atau ekstensi PlantUML di VS Code/Cursor, lalu export sebagai PNG/SVG untuk lampiran skripsi.

```plantuml
@startuml ClassDiagram-MasjidAnnur
skinparam classAttributeIconSize 0
skinparam packageStyle rectangle
skinparam shadowing false
skinparam linetype ortho

' ─── Autentikasi & Notifikasi ───────────────────────────────────
package "Autentikasi & Notifikasi" {

  class User <<Entity>> {
    - id : bigint
    - name : string
    - email : string
    - password : string
    - role : string
    - created_at : datetime
    - updated_at : datetime
    --
    + canAccessPanel() : bool
    + fcmTokens() : HasMany
  }

  class FcmToken <<Entity>> {
    - id : bigint
    - user_id : bigint {nullable}
    - token : text
    - token_hash : string
    - user_agent : text
    - platform : string
    - is_active : boolean
    - last_seen_at : datetime
    - created_at : datetime
    - updated_at : datetime
    --
    + user() : BelongsTo
    + hashToken(token) : string
  }

  class NotificationSetting <<Singleton>> {
    - id : bigint
    - notifications_enabled : boolean
    - prompt_on_load : boolean
    - auto_weekly_pembangunan_enabled : boolean
    - auto_weekly_pembangunan_time : time
    - auto_routine_reminder_enabled : boolean
    - auto_routine_reminder_time : time
    - default_target_audience : string
    - default_click_action_url : string
    - default_icon_url : string
    - created_at : datetime
    - updated_at : datetime
    --
    + instance() : NotificationSetting
  }

  class PushNotification <<Entity>> {
    - id : bigint
    - created_by_user_id : bigint {nullable}
    - title : string
    - body : text
    - image_url : string
    - click_action_url : string
    - target_audience : string
    - status : string
    - scheduled_at : datetime
    - queued_at : datetime
    - sent_at : datetime
    - total_recipients : int
    - success_count : int
    - failure_count : int
    - last_error : text
    - payload : json
    - created_at : datetime
    - updated_at : datetime
    --
    + createdBy() : BelongsTo
  }
}

' ─── Transaksi Publik & Keuangan ────────────────────────────────
package "Transaksi & Keuangan" {

  class Donation <<Entity>> {
    - id : bigint
    - full_name : string
    - phone : string
    - address : string
    - category : enum
    - amount : decimal
    - source : string
    - payment_method : string
    - receipt_path : string
    - created_at : datetime
    - updated_at : datetime
  }

  class Expense <<Entity>> {
    - id : bigint
    - title : string
    - amount : decimal
    - expense_date : date
    - notes : text
    - created_at : datetime
    - updated_at : datetime
  }

  class ContactMessage <<Entity>> {
    - id : bigint
    - name : string
    - email : string
    - message : text
    - created_at : datetime
    - updated_at : datetime
  }
}

' ─── CMS Halaman & Pengaturan Situs ─────────────────────────────
package "CMS Halaman & Pengaturan Situs" {

  class SiteSettings <<Singleton>> {
    - id : bigint
    - brand_primary : string
    - brand_secondary : string
    - logo_path : string
    - phone : string
    - email : string
    - address_short : string
    - address_full : text
    - map_url : string
    - prayer_latitude : float
    - prayer_longitude : float
    - footer_tagline : string
    - main_navigation : json
    - page_headers : json
    - arisma_whatsapp : string
    - arisma_email : string
    - created_at : datetime
    - updated_at : datetime
    --
    + instance() : SiteSettings
  }

  class ProfilePageContent <<Singleton>> {
    - id : bigint
    - hero_image : string
    - hero_kicker : string
    - mosque_name : string
    - address_short : string
    - history : text
    - history_timeline : json
    - history_story_kicker : string
    - history_section_title : string
    - history_summary_card_title : string
    - history_timeline_card_title : string
    - vision : text
    - vision_note : text
    - missions : json
    - vision_section_kicker : string
    - vision_section_title : string
    - structure : json
    - structure_section_kicker : string
    - structure_section_title : string
    - structure_subnote : text
    - created_at : datetime
    - updated_at : datetime
    --
    + instance() : ProfilePageContent
  }

  class ActivitiesPageContent <<Singleton>> {
    - id : bigint
    - page_kicker : string
    - page_title : string
    - routine_description : text
    - routine_tab_label : string
    - holiday_tab_label : string
    - routine_programs : json
    - holiday_events : json
    - created_at : datetime
    - updated_at : datetime
    --
    + instance() : ActivitiesPageContent
  }

  class DonationPageContent <<Singleton>> {
    - id : bigint
    - page_title : string
    - intro_kicker : string
    - intro_title : string
    - intro_lead : text
    - intro_mini_payment_label : string
    - intro_mini_payment_value : string
    - intro_mini_confirm_label : string
    - intro_mini_confirm_value : string
    - form_kicker : string
    - form_title : string
    - payment_section_kicker : string
    - payment_section_title : string
    - categories : json
    - payment_methods : json
    - created_at : datetime
    - updated_at : datetime
    --
    + instance() : DonationPageContent
  }
}

' ─── CMS Beranda (section) ──────────────────────────────────────
package "CMS Beranda" {

  class HomeHero <<Singleton>> {
    - id : bigint
    - hero_kicker : string
    - hero_title : string
    - hero_subtitle : text
    - hero_image : string
    - hero_verse_translation : text
    - hero_verse_ref : string
    - hero_verse_arabic : text
    - hero_cta_label : string
    - hero_cta_route : string
    - created_at : datetime
    - updated_at : datetime
    --
    + instance() : HomeHero
  }

  class HomeAbout <<Singleton>> {
    - id : bigint
    - kicker : string
    - title : string
    - body : text
    - about_images : json
    - cta_primary_label : string
    - cta_primary_route : string
    - cta_secondary_label : string
    - cta_secondary_route : string
    - created_at : datetime
    - updated_at : datetime
    --
    + instance() : HomeAbout
  }

  class HomeOfficerRoster <<Singleton>> {
    - id : bigint
    - section_kicker : string
    - section_title : string
    - officers : json
    - created_at : datetime
    - updated_at : datetime
    --
    + instance() : HomeOfficerRoster
  }

  class HomePageMedia <<Singleton>> {
    - id : bigint
    - video_section_title : string
    - video_url : string
    - video_file : string
    - video_embed_html : text
    - map_section_title : string
    - map_embed_url : text
    - created_at : datetime
    - updated_at : datetime
    --
    + instance() : HomePageMedia
  }

  class HomeConstructionHighlight <<Singleton>> {
    - id : bigint
    - kicker : string
    - heading : string
    - total_caption : string
    - goal_amount : int
    - cta_label : string
    - created_at : datetime
    - updated_at : datetime
    --
    + instance() : HomeConstructionHighlight
  }

  class HomeDonationPitch <<Singleton>> {
    - id : bigint
    - kicker : string
    - title : string
    - body : text
    - cta_primary_label : string
    - cta_primary_route : string
    - cta_secondary_label : string
    - cta_secondary_route : string
    - created_at : datetime
    - updated_at : datetime
    --
    + instance() : HomeDonationPitch
  }

  class HomeActivitySection <<Singleton>> {
    - id : bigint
    - kicker : string
    - heading : string
    - created_at : datetime
    - updated_at : datetime
    --
    + instance() : HomeActivitySection
    + items() : HasMany
  }

  class HomeActivityItem <<Entity>> {
    - id : bigint
    - home_activity_section_id : bigint
    - sort_order : int
    - activity_type : string
    - image : string
    - title : string
    - description : text
    - created_at : datetime
    - updated_at : datetime
    --
    + section() : BelongsTo
  }

  class HomeSupportSection <<Singleton>> {
    - id : bigint
    - kicker : string
    - heading : string
    - side_image : string
    - created_at : datetime
    - updated_at : datetime
    --
    + instance() : HomeSupportSection
    + cards() : HasMany
  }

  class HomeSupportCard <<Entity>> {
    - id : bigint
    - home_support_section_id : bigint
    - sort_order : int
    - image : string
    - title : string
    - description : text
    - cta_label : string
    - cta_link : string
    - created_at : datetime
    - updated_at : datetime
    --
    + section() : BelongsTo
  }

  class HomeEventSection <<Singleton>> {
    - id : bigint
    - kicker : string
    - heading : string
    - side_image : string
    - created_at : datetime
    - updated_at : datetime
    --
    + instance() : HomeEventSection
    + events() : HasMany
  }

  class HomeUpcomingEvent <<Entity>> {
    - id : bigint
    - home_event_section_id : bigint
    - sort_order : int
    - title : string
    - starts_at : datetime
    - summary : text
    - created_at : datetime
    - updated_at : datetime
    --
    + section() : BelongsTo
  }
}

' ─── Relasi ─────────────────────────────────────────────────────
User "1" --> "0..*" FcmToken : memiliki
User "1" --> "0..*" PushNotification : membuat

HomeActivitySection "1" *-- "0..*" HomeActivityItem : berisi
HomeSupportSection "1" *-- "0..*" HomeSupportCard : berisi
HomeEventSection "1" *-- "0..*" HomeUpcomingEvent : berisi

@enduml
```

---

## 4. Diagram per modul — format B5 (disarankan untuk skripsi)

Diagram dibagi menjadi **lima gambar** agar muat di kertas **B5 portrait** dengan atribut lengkap. Semua file PlantUML berada di folder `docs/` dengan skin inline (arah `top to bottom`, font kompak). **PlantUML Online tidak mendukung `!include` file lokal** — salin isi satu file `.puml` utuh, jangan hanya baris `@startuml` + `!include`.

| Gambar skripsi | File PlantUML | Isi |
|----------------|---------------|-----|
| **Gambar 4.1** | `class-diagram-4-1-auth-notifikasi.puml` | `User`, `FcmToken`, `PushNotification`, `NotificationSetting` |
| **Gambar 4.2** | `class-diagram-4-2-transaksi.puml` | `Donation`, `Expense`, `ContactMessage` |
| **Gambar 4.3** | `class-diagram-4-3-cms-halaman.puml` | `SiteSettings`, `ProfilePageContent`, `ActivitiesPageContent`, `DonationPageContent` |
| **Gambar 4.4** | `class-diagram-4-4-beranda-singleton.puml` | Section beranda singleton: `HomeHero`, `HomeAbout`, `HomeOfficerRoster`, `HomeConstructionHighlight`, `HomeDonationPitch`, `HomePageMedia` |
| **Gambar 4.5** | `class-diagram-4-5-beranda-relasional.puml` | Section relasional + integrasi `ActivitiesPageContent` → grid kegiatan & agenda terdekat |

### Catatan desain diagram

- Relasi **User → FcmToken** (bukan NotificationSetting → FcmToken).
- **NotificationSetting** adalah singleton pengaturan global, tanpa relasi FK ke kelas lain.
- **Gambar 4.5** menampilkan dependency `ActivitiesPageContent` ..> `HomeActivitySection` / `HomeEventSection` karena runtime beranda mengambil data kegiatan dari halaman Kegiatan, bukan dari input manual CMS beranda.
- Tabel `home_activity_items` dan `home_upcoming_events` masih ada di database, tetapi ditandai dengan catatan pada diagram karena tampilan beranda memakai sumber data terintegrasi.

### Cara export per gambar

1. Buka ekstensi **PlantUML** di Cursor/VS Code, atau [PlantUML Online](https://www.plantuml.com/plantuml/uml).
2. Salin **seluruh isi** file `.puml` yang diinginkan (dari `@startuml` sampai `@enduml`) — jangan pakai `!include` di PlantUML Online.
3. Export PNG/SVG → sisipkan ke Word dengan keterangan *Gambar 4.1*, *Gambar 4.2*, dst.

Contoh perintah CLI (jika PlantUML terpasang):

```bash
cd docs
plantuml -tpng class-diagram-4-1-auth-notifikasi.puml
plantuml -tpng class-diagram-4-2-transaksi.puml
plantuml -tpng class-diagram-4-3-cms-halaman.puml
plantuml -tpng class-diagram-4-4-beranda-singleton.puml
plantuml -tpng class-diagram-4-5-beranda-relasional.puml
```

---

## 5. Tabel ringkasan kelas domain

| No | Kelas | Tabel database | Peran dalam sistem |
|----|-------|----------------|--------------------|
| 1 | User | users | Akun panel admin (super admin, CMS, keuangan) |
| 2 | FcmToken | fcm_tokens | Token perangkat untuk push notification |
| 3 | NotificationSetting | notification_settings | Pengaturan global notifikasi (singleton) |
| 4 | PushNotification | push_notifications | Riwayat & jadwal push notification |
| 5 | Donation | donations | Data donasi website & input admin |
| 6 | Expense | expenses | Data pengeluaran masjid |
| 7 | ContactMessage | contact_messages | Pesan dari formulir kontak |
| 8 | SiteSettings | site_settings | Brand, navigasi, header halaman, koordinat salat |
| 9 | ProfilePageContent | profile_page_contents | Konten halaman profil & sejarah |
| 10 | ActivitiesPageContent | activities_page_contents | Konten halaman kegiatan & jadwal |
| 11 | DonationPageContent | donation_page_contents | Konten halaman donasi |
| 12 | HomeHero | home_heroes | Section hero beranda |
| 13 | HomeAbout | home_abouts | Section tentang masjid |
| 14 | HomeOfficerRoster | home_officer_rosters | Jadwal petugas sholat |
| 15 | HomePageMedia | home_page_media | Video & peta beranda |
| 16 | HomeConstructionHighlight | home_construction_highlights | Highlight progres pembangunan |
| 17 | HomeDonationPitch | home_donation_pitches | Ajakan donasi di beranda |
| 18 | HomeActivitySection | home_activity_sections | Header section kegiatan beranda |
| 19 | HomeActivityItem | home_activity_items | Item kegiatan di beranda |
| 20 | HomeSupportSection | home_support_sections | Header section dukungan |
| 21 | HomeSupportCard | home_support_cards | Kartu kategori dukungan |
| 22 | HomeEventSection | home_event_sections | Header section agenda |
| 23 | HomeUpcomingEvent | home_upcoming_events | Item kegiatan terdekat |

**Total: 23 kelas domain**

---

## 6. Penjelasan relasi (contoh paragraf skripsi)

> Relasi antar kelas pada sistem ini sebagian besar bersifat komposisi pada modul beranda. Kelas `HomeActivitySection`, `HomeSupportSection`, dan `HomeEventSection` masing-masing memiliki relasi one-to-many terhadap `HomeActivityItem`, `HomeSupportCard`, dan `HomeUpcomingEvent`. Pada modul notifikasi, kelas `User` berelasi one-to-many dengan `FcmToken` dan `PushNotification`, di mana admin yang mengirim notifikasi tercatat melalui atribut `created_by_user_id`; `NotificationSetting` berdiri sendiri sebagai konfigurasi global. Kelas `Donation` dan `Expense` tidak memiliki foreign key langsung ke `User` karena sumber data donasi dibedakan melalui atribut `source` (website atau admin). Kelas konten halaman (`ProfilePageContent`, `ActivitiesPageContent`, `DonationPageContent`, serta section beranda) diakses sebagai singleton melalui metode `instance()` sehingga hanya menyimpan satu konfigurasi aktif per section. Untuk tampilan kegiatan di beranda, kelas `ActivitiesPageContent` terintegrasi dengan section beranda melalui logika aplikasi (`HomepageActivityCatalog`), sehingga grid kegiatan dan agenda terdekat bersumber dari jadwal halaman Kegiatan.

---

## 7. Entitas yang sengaja tidak dimodelkan

| Entitas | Alasan |
|---------|--------|
| `home_page_contents` | Tabel legacy; sudah diganti section beranda terpisah |
| `sessions`, `password_reset_tokens` | Infrastruktur autentikasi Laravel |
| `cache`, `cache_locks` | Infrastruktur caching Laravel |
| `jobs`, `job_batches`, `failed_jobs` | Infrastruktur antrian Laravel |
| `migrations` | Metadata migrasi database |
| `page_headers` (sebagai tabel) | Merupakan atribut JSON pada `SiteSettings` |
| `categories`, `payment_methods` (sebagai tabel) | Merupakan atribut JSON pada `DonationPageContent` |
| `routine_programs`, `holiday_events` (sebagai tabel) | Merupakan atribut JSON pada `ActivitiesPageContent` |

---

## 8. Cara menghasilkan gambar untuk skripsi

**Disarankan:** export lima file pada bagian 4 (`class-diagram-4-1-*.puml` … `class-diagram-4-5-*.puml`).

1. Install ekstensi *PlantUML* di Cursor/VS Code, atau buka https://www.plantuml.com/plantuml/uml
2. Buka file `.puml` dari folder `docs/` dan salin isi lengkapnya ke editor PlantUML
3. Export PNG/SVG
4. Sisipkan ke Word dengan keterangan *Gambar 4.1* s.d. *Gambar 4.5*

**Alternatif (satu halaman penuh):** salin blok PlantUML dari bagian 3 (diagram detail lengkap) — cocok untuk lampiran, bukan isi bab utama format B5.

---

## 9. Saran penempatan di skripsi

| Urutan subbab | Isi |
|---------------|-----|
| Pengantar singkat | Paragraf bagian 1 |
| Gambar 4.1–4.5 | Diagram per modul (bagian 4), satu gambar per halaman B5 |
| Penjelasan modul | Tabel bagian 5 + paragraf bagian 6 |
| Gambar overview (opsional) | Diagram ringkas bagian 2, jika dibutuhkan gambaran besar di awal subbab |
| Catatan desain | Entitas yang tidak dimodelkan (bagian 7) |
