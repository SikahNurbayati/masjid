# Class Diagram — Sistem Informasi Website Masjid Annur

Dokumen ini siap digunakan pada subbab **Class Diagram** skripsi. Berisi teks pengantar, diagram PlantUML, dan penjelasan relasi antar kelas domain.

---

## 1. Teks pengantar (contoh untuk skripsi)

> Class diagram pada penelitian ini memodelkan struktur data dan relasi antar entitas utama pada Sistem Informasi Website Masjid Annur. Diagram dibatasi pada kelas domain yang benar-benar digunakan dalam aplikasi, meliputi modul autentikasi panel admin, manajemen konten website (CMS), transaksi donasi dan pengeluaran, serta notifikasi push. Tabel infrastruktur Laravel (misalnya `sessions`, `jobs`, `cache`) tidak dimodelkan karena bukan bagian dari kebutuhan fungsional sistem. Konten beranda yang awalnya disimpan pada satu tabel terpusat telah direfaktor menjadi beberapa kelas section agar struktur data lebih modular; oleh karena itu class diagram menggunakan kelas `HomeHero`, `HomeAbout`, dan section beranda lainnya, bukan tabel legacy `home_page_contents`.

---

## 2. Diagram ringkas (overview)

Gunakan diagram ini di awal subbab sebagai gambaran besar, lalu lanjutkan dengan diagram detail per modul.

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

## 4. Diagram per modul (opsional, untuk halaman terpisah)

### 4.1 Modul autentikasi & notifikasi

```plantuml
@startuml ClassDiagram-Auth-Notifikasi
skinparam classAttributeIconSize 0
skinparam shadowing false

class User {
  - id : bigint
  - name : string
  - email : string
  - password : string
  - role : string
}

class FcmToken {
  - id : bigint
  - user_id : bigint
  - token : text
  - token_hash : string
  - is_active : boolean
}

class NotificationSetting <<Singleton>> {
  - notifications_enabled : boolean
  - prompt_on_load : boolean
  - auto_weekly_pembangunan_enabled : boolean
  - auto_routine_reminder_enabled : boolean
}

class PushNotification {
  - id : bigint
  - created_by_user_id : bigint
  - title : string
  - body : text
  - target_audience : string
  - status : string
}

User "1" --> "0..*" FcmToken
User "1" --> "0..*" PushNotification
@enduml
```

### 4.2 Modul keuangan & transaksi

```plantuml
@startuml ClassDiagram-Keuangan
skinparam classAttributeIconSize 0
skinparam shadowing false

class Donation {
  - id : bigint
  - full_name : string
  - phone : string
  - category : enum
  - amount : decimal
  - source : string
  - payment_method : string
  - receipt_path : string
}

class Expense {
  - id : bigint
  - title : string
  - amount : decimal
  - expense_date : date
  - notes : text
}

class ContactMessage {
  - id : bigint
  - name : string
  - email : string
  - message : text
}
@enduml
```

### 4.3 Modul CMS beranda

```plantuml
@startuml ClassDiagram-CMS-Beranda
skinparam classAttributeIconSize 0
skinparam shadowing false
left to right direction

class HomeHero <<Singleton>>
class HomeAbout <<Singleton>>
class HomeOfficerRoster <<Singleton>>
class HomePageMedia <<Singleton>>
class HomeConstructionHighlight <<Singleton>>
class HomeDonationPitch <<Singleton>>

class HomeActivitySection <<Singleton>> {
  + items()
}
class HomeActivityItem

class HomeSupportSection <<Singleton>> {
  + cards()
}
class HomeSupportCard

class HomeEventSection <<Singleton>> {
  + events()
}
class HomeUpcomingEvent

HomeActivitySection "1" *-- "0..*" HomeActivityItem
HomeSupportSection "1" *-- "0..*" HomeSupportCard
HomeEventSection "1" *-- "0..*" HomeUpcomingEvent
@enduml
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

> Relasi antar kelas pada sistem ini sebagian besar bersifat komposisi pada modul beranda. Kelas `HomeActivitySection`, `HomeSupportSection`, dan `HomeEventSection` masing-masing memiliki relasi one-to-many terhadap `HomeActivityItem`, `HomeSupportCard`, dan `HomeUpcomingEvent`. Pada modul notifikasi, kelas `User` berelasi one-to-many dengan `FcmToken` dan `PushNotification`, di mana admin yang mengirim notifikasi tercatat melalui atribut `created_by_user_id`. Kelas `Donation` dan `Expense` tidak memiliki foreign key langsung ke `User` karena sumber data donasi dibedakan melalui atribut `source` (website atau admin). Kelas konten halaman (`ProfilePageContent`, `ActivitiesPageContent`, `DonationPageContent`, serta section beranda) diakses sebagai singleton melalui metode `instance()` sehingga hanya menyimpan satu konfigurasi aktif per section.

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

1. Buka https://www.plantuml.com/plantuml/uml
2. Salin isi blok `plantuml` dari bagian 2 atau 3
3. Klik **Submit** → unduh PNG/SVG
4. Sisipkan gambar ke dokumen Word dengan keterangan, misalnya:  
   *Gambar X. Class diagram overview Sistem Informasi Website Masjid Annur*

**Alternatif:** install ekstensi *PlantUML* di VS Code/Cursor, buat file `docs/class-diagram.puml`, lalu export dari preview.

---

## 9. Saran penempatan di skripsi

| Urutan subbab | Isi |
|---------------|-----|
| Pengantar singkat | Paragraf bagian 1 |
| Gambar 1 | Diagram overview (bagian 2) |
| Penjelasan modul | Tabel bagian 5 + paragraf bagian 6 |
| Gambar 2 (opsional) | Diagram detail lengkap (bagian 3) atau diagram per modul (bagian 4) |
| Catatan desain | Entitas yang tidak dimodelkan (bagian 7) |
