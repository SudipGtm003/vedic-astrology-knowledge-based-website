# ER Diagram & Schema Notes — Vedic Astrology Learn

Companion document to `sql/schema.sql`. Use this for your report's
"Database Design" chapter and to draw the ER diagram in draw.io / Lucidchart.

---

## 1. Entity Groups

The schema is split into nine logical groups (30 tables) so the diagram stays
readable. In draw.io, place each group inside a rectangle labelled by section.

| Group | Tables | DDL lives in |
|---|---|---|
| A. Users | `users` | `schema.sql` |
| B. Content | `categories`, `topics`, `topic_content`, `topic_remedies`, `related_topics` | `schema.sql` |
| C. Canonical entities | `grahas`, `bhavas`, `rashis` | `schema.sql` |
| D. Combinations (2-axis) | `graha_bhava`, `graha_rashi` | `schema.sql` |
| E. LMS | `courses`, `lessons`, `enrollments`, `lesson_progress` | `schema.sql` |
| F. Search & audit | `search_index`, `activity_log` | `schema.sql` |
| G. Mantras | `mantras` (standalone, no FK) | `schema.sql` |
| H. Expanded combinations (3-axis) | `graha_bhava_rashi`, `graha_nakshatra`, `graha_graha`, `dasha_faladesh` | `seed_combo_expanded.sql` |
| I. Combination knowledge base | `combo_bhavas`, `combo_rashis`, `combo_grahas`, `combo_relations`, `combo_texts`, `combo_group_texts`, `combo_graha_fal`, `combo_bhavesh_fal` — lookup tables, **no FKs by design** | `schema.sql` §9, data from `seed_combo_lookup.sql` |

---

## 2. Relationship Map (Mermaid)

Paste this into any Mermaid renderer to get the diagram instantly.

```mermaid
erDiagram
    categories   ||--o{ topics        : "categorises"
    topics       ||--|| topic_content  : "has detail"
    topics       ||--o{ topic_remedies : "has remedies"
    topics       ||--o{ related_topics : "relates to"
    related_topics }o--|| topics       : "reverse link"

    grahas       ||--o{ graha_bhava    : "placed in"
    bhavas       ||--o{ graha_bhava    : "receives"
    grahas       ||--o{ graha_rashi    : "signs"
    rashis       ||--o{ graha_rashi    : "holds"
    grahas       ||--o{ rashis         : "rules"

    grahas       ||--o{ graha_bhava_rashi : "in house+sign"
    bhavas       ||--o{ graha_bhava_rashi : "house side of"
    rashis       ||--o{ graha_bhava_rashi : "sign side of"
    grahas       ||--o{ graha_nakshatra   : "occupies"
    topics       ||--o{ graha_nakshatra   : "nakshatra topic"
    grahas       ||--o{ graha_graha       : "first planet"
    grahas       ||--o{ dasha_faladesh    : "dasha lord (x3)"

    courses      ||--o{ lessons        : "contains"
    users        ||--o{ enrollments    : "joins"
    courses      ||--o{ enrollments    : "has"
    users        ||--o{ lesson_progress: "tracks"
    lessons      ||--o{ lesson_progress: "tracked in"
    users        ||--o{ activity_log   : "performs"
    %% mantras + the 8 combo_* knowledge-base tables have no FKs:
    %% standalone reference data — draw them as free entities.
```

---

## 3. Cardinality Table (for your report)

Write this straight into the "Relationships" section.

| # | Relationship | Type | FK → PK | Rule |
|---|---|---|---|---|
| 1 | `categories` 1 → N `topics` | 1:N | `topics.category_id` | `ON DELETE RESTRICT` — a topic must always have a valid category |
| 2 | `topics` 1 → 1 `topic_content` | 1:1 | `topic_content.topic_id` (also its PK) | `ON DELETE CASCADE` |
| 3 | `topics` 1 → N `topic_remedies` | 1:N | `topic_remedies.topic_id` | `ON DELETE CASCADE` |
| 4 | `topics` N → N `topics` (self) | M:N | via `related_topics` composite PK | `ON DELETE CASCADE`, `CHECK` blocks self-link |
| 5 | `grahas` N → N `bhavas` | M:N | `graha_bhava` composite PK | `ON DELETE CASCADE` — **this is the combo engine** |
| 6 | `grahas` N → N `rashis` | M:N | `graha_rashi` composite PK | `ON DELETE CASCADE` — **this is the combo engine** |
| 7 | `grahas` 1 → N `rashis` | 1:N | `rashis.ruler_graha_id` | `ON DELETE SET NULL` — a sign can survive its ruler being removed |
| 8 | `courses` 1 → N `lessons` | 1:N | `lessons.course_id` | `ON DELETE CASCADE` |
| 9 | `users` N → N `courses` | M:N | `enrollments` `UNIQUE(user_id, course_id)` | Prevents double-enrolment |
| 10 | `users` N → N `lessons` | M:N | `lesson_progress` composite PK | Progress tracking |
| 11 | `users` 1 → N `activity_log` | 1:N | `activity_log.user_id` | Audit trail |
| 12 | `grahas` N → N `bhavas` × `rashis` (3-axis) | M:N | `graha_bhava_rashi` composite PK — **1296** rows | `ON DELETE CASCADE` — the third combination axis; health/spiritual columns added by `seed_combo_health_spiritual.sql` |
| 13 | `grahas` N → N `topics` (nakshatra) | M:N | `graha_nakshatra` composite PK — **243** rows | `ON DELETE CASCADE` — nakshatras are `topics` rows under category `nakshatra` |
| 14 | `grahas` N → N `grahas` (self) | M:N | `graha_graha` `(graha_id, graha2_id)` — **81** rows | `ON DELETE CASCADE` — graha-to-graha relationships |
| 15 | `grahas` ×3 → `dasha_faladesh` | M:N:N | `dasha_faladesh` `(maha_id, antar_id, praty_id)` — **729** rows | `ON DELETE CASCADE` — maha/antar/praty dasha lords |
| 16 | `combo_*` lookup tables (group I) | none | own surrogate/natural PKs | **No FKs by design** — reference lists; reload with `seed_combo_lookup.sql` |

---

## 4. Normalisation Proof (3NF)

This is the section examiners check. Argue each normal form explicitly.

### 1NF — Atomic
- Every column holds a single value. No lists, no composite fields.
- Multi-valued data was **extracted** into child tables:
  - one topic's many remedies → `topic_remedies`
  - topic-to-topic links → `related_topics`
  - `related_topics` is a genuine repeating group, not a comma-separated string.

### 2NF — No partial dependency
- `graha_bhava` and `graha_rashi` use a **composite key** `(graha_id, bhava_id)` / `(graha_id, rashi_id)`.
- All non-key columns (`interpretation_np`, `challenges`, `remedies`, …) depend on the **whole** pair, not on one part.
  - `challenges` describes *Saturn in the 7th*, not *Saturn generally* and not *the 7th generally*.
  - If it depended on one part, it would have to move to `grahas` or `bhavas`. It does not.
- `lesson_progress` key `(user_id, lesson_id)` — both columns are the PK, so no partial dependency is possible.
- Conclusion: **2NF holds.**

### 3NF — No transitive dependency
- Non-key attributes depend only on the key, not on other non-key attributes.
- The apparent counter-example was `bhavas` ↔ `graha_bhava`:
  - `bhavas` stores fixed attributes (`house_number`, `sanskrit_name`, `name_np`) — the lookup.
  - `graha_bhava` stores only *relationship* data.
  - No column in `bhavas` depends on a column in `graha_bhava`. Deleting all combos leaves a valid sign list.
- `rashis.element` is functionally determined by `rashis` alone, not by any other non-key column — the composite key is just `id`, so 3NF is trivially satisfied.
- Conclusion: **3NF holds. No BCND violation found.**

> If asked about BCND: the only candidate keys are single-column `id`s and the
> composite pairs. Every determinant in the schema is either a key or a foreign
> key that is itself a key in the referenced table, so all determinants are
> candidate keys. **BCNF holds.**

---

## 5. Design Decisions (justify these in the viva)

| Decision | Why |
|---|---|
| **`utf8mb4` + `utf8mb4_unicode_ci`** | `utf8` (3-byte) cannot store some Devanagari and Sanskrit conjuncts, and cannot store emoji. Nepal's script requires `utf8mb4`. |
| **`ENUM` for `users.role`, `mantras.cat_code`** | Compact and self-documenting; the DB rejects invalid values, so PHP cannot insert `'adminn'` or an unknown mantra type. (Quizzes were removed from the project — there is no `correct_option` column.) |
| **Composite PK on junction tables** | Makes duplicate combinations impossible at the storage layer, not just in application code. |
| **1:1 split of `topics` / `topic_content`** | Listing pages only need `topics`. Without the split, every sidebar query would drag `MEDIUMTEXT` through the join. This is a deliberate performance normalisation. |
| **`ON DELETE CASCADE` on content** | Deleting a topic must not orphan its remedies or combo rows. |
| **`ON DELETE RESTRICT` on `topics.category_id`** | Accidentally deleting a category must fail loudly, not silently remove 300 topics. |
| **`ON DELETE SET NULL` on `rashis.ruler_graha_id`** | A sign's ruler is descriptive metadata; losing it is preferable to blocking the delete. |
| **`search_index` as a derived table** | It is a read-optimised projection. Rebuilding it is cheap; never treat it as the source of truth. |
| **`activity_log`** | Demonstrates the separation of authentication from authorisation and keeps an audit trail of user actions. |

---

## 6. Draw.io Setup (5 minutes)

1. Open [app.diagrams.net](https://app.diagrams.net).
2. **Entity** shape per table. Enable *Entity Relation* → *Show cardinality*.
3. Draw the nine group rectangles from §1 behind the tables.
4. Start with the two junction tables `graha_bhava` and `graha_rashi` in the centre — they are the heart of the project.
5. Save as PNG at ≥150 DPI for the report appendix.

---

## 7. Before You Run schema.sql

1. **`CHECK` constraints** — MySQL 5.7 ignores them entirely; MySQL 8.0.16+ **and** MariaDB 10.2+ both enforce `chk_not_self`. On any current XAMPP the rule is active, and the PHP layer validates the link as well, so either layer blocks a self-reference.
2. **Admin password** — `schema.sql` seeds a real bcrypt hash for `admin@vedic.local` / `admin123`. Change it right after the first login, or generate a fresh hash with:
   ```bash
   php -r "echo password_hash('new-password', PASSWORD_DEFAULT), PHP_EOL;"
   ```
3. **Import** — double-click `sql/install.bat`. It asks for confirmation, backs up any existing database to `sql\backup\`, imports the schema plus every seed, and rebuilds `search_index`. Manual alternative:
   ```bash
   mysql -u root -p < sql/schema.sql
   ```
4. **Verify** with the queries at the bottom of `schema.sql`. Expected after `schema.sql`: **10 categories**, 9 grahas, 12 bhavas, 12 rashis, 1 admin user. The full `install.bat` run finishes by printing its own verification table: 150 topics, 396 mantras, 1296/243/81/729 expanded-combination rows and 787 `search_index` rows.

---

## 8. What Is Still Missing (Phase 2)

These are deliberately not in the schema. Do not add them unless you have the
content to fill them, or the empty tables will look unfinished:

- ~~`bhava_rashi`~~ **shipped in v1**: implemented as `graha_bhava_rashi`
  (9 × 12 × 12 = 1296) together with `graha_nakshatra`, `graha_graha` and
  `dasha_faladesh` — see groups H–I in §1
- `nakshatras`, `tithis`, `yogas`, `karanas` as canonical entities — these are
  currently only `topics` rows under their categories, which is enough for
  learning content but not for a combo engine
- `consultations` + `consult_slots` — the 1:1 booking revenue line from the
  business model; needs a calendar UI, so it belongs in its own phase
