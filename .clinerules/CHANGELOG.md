# CHANGELOG — dognet

## Точка остановки (HANDOFF)
- Ветка: `dognet.dev` — синхронизирована с `origin/dognet.dev`. Коммиты 2026-12-10: `86b8956`
  (кнопка «Экспорт в Excel» в табе «Выполнение» + обработчик `.xlsx`), далее — коммит журнала
  `.clinerules/`.
- Работа по задачам **завершена**: таб 2 «Этапы договора» и таб 3 «Счета-фактуры» —
  чекбоксы в отдельном первом столбце, сумма отмеченных под таблицей, «выделить / снять все»
  в `<th>`, у таба 3 дополнительно `dataTables_length` (5/10/50/Все, `float: right`) и галочка
  «вывести все записи без разбивки на страницы». Всё перенесено в `restr_4` и запушено
  (рабочие файлы табов 2/3 в `restr_4` — из последних коммитов; сравнения с `restr_4 copy`
  больше нет, см. ниже).
- Не закоммичено: ничего. Песочница `php/examples/simple/docview/docview-details/restr_4 copy/`
  удалена 2026-12-10 (была untracked, 101 файл, побайтово совпадала с `restr_4`); изменения из неё
  перенесены в `restr_4` — см. `notes/20261210.6.md`. Каталога `docview-edit/restr_4 copy/`
  из `notes/20261209.7.md` не было — путь в той заметке ошибочный (см. `notes/20261210.1.md`).
- Роутер `dognet-docview.php` — в исходном виде: временная ветка «superadmin/1011 → `restr_4 copy`»
  откачена, обе ветки снова включают `restr_4`.
- Устаревшие `* copy.php` (отслеживаются git, расходятся с рабочими файлами, правок от 2026-12-09
  в них нет): `docview-edit/restr_4/tabs/…tab2_kalplans copy.php` (`98d26d2`, 2026-08-27),
  `…tab3_kalplanchf copy.php` (`7dc7ebe`, 2026-08-06), `…process/functions/funcDognet-AvChf.Inc copy.php`
  (`85476f7`, 2024-05-13); ещё 4 файла в `docview-details/restr_4` — `tabs/…tab5_zadolg copy.php`
  (`aa56a0a`, 2025-04-16) и `tmp/…(restr_3)-tab{2_oplata,3_zatraty,5_zadolg} copy.php` (`85476f7`,
  2024-05-13). Не трогал; кандидаты на удаление отдельным коммитом.
- Проверки (2026-12-10): `php -l` по `dognet-docview-details(restr_4)-tab2_progress.php` и
  `…-tab2_progress-export-xlsx.php` — без ошибок; сборка xlsx проверена чтением стилей по 8 ячейкам
  (границы), запись файла локально невозможна — нет `ext-zip`, на стенде есть.
- Открытый вопрос (не блокирует): ширины колонок таба 2 заданы и в `css/docview-edit-tab2_kalplans.css`
  (обновлён), и в inline `<style>` внутри PHP таба — inline перекрывает CSS. Расхождения:
  `nth-child(1)` 3% против 2%, `nth-child(4)` 45% против `auto`. Решить, где оставить.
- Следующий шаг: проверить таб 3 в браузере на стенде (Ctrl+F5): список длины страницы справа,
  пункт «Все», галочка «вывести все», отметки и сумма. Отдельной задачей — решить судьбу устаревших
  `* copy.php` (удалить одним коммитом, см. `notes/20261210.1.md`).
- Следующий шаг по экспорту: на стенде открыть карточку договора
  (`/dognet/dognet-docview.php?docview_type=details&uniqueID=<код>`), вкладка «Выполнение» →
  «Экспорт в Excel»: ожидается новая вкладка со скачиванием `.xlsx`, шапка `Сформировано: <дата>`,
  тонкая сетка + внешняя рамка (см. `notes/20261210.2.md`, `notes/20261210.6.md`).

## В работе
- Активных задач нет. Экспорт таба «Выполнение» в `.xlsx` перенесён в `restr_4` и закоммичен
  (`86b8956`); осталось проверить на стенде в браузере.
- Таб 3 «Счета-фактуры» перенесён в `restr_4` и запушен (`1241b2b`) — осталось **проверить
  в браузере** на стенде.
- Открытый вопрос: где держать ширины колонок таба 2 — в `css/docview-edit-tab2_kalplans.css`
  (там правки пользователя, но они перекрываются inline `<style>` в PHP таба) или в `<style>`
  внутри `dognet-docview-edit(restr_4)-tab2_kalplans.php`.

## Что сделано
| Дата | Что сделано | Файлы | Заметка |
|---|---|---|---|
| 2026-12-09 | Таб 2 «Этапы договора»: чекбоксы в строках + сумма отмеченных этапов под таблицей | `restr_4 copy/tabs/dognet-docview-edit(restr_4)-tab2_kalplans.php` | `notes/20261209.1.md` |
| 2026-12-09 | Таб 2: чекбокс вынесен в отдельный первый столбец (сдвиг `columns`/`columnDefs`/`order`, `<thead>`, ширины через `<style>` в файле) | `restr_4 copy/tabs/dognet-docview-edit(restr_4)-tab2_kalplans.php` | `notes/20261209.2.md` |
| 2026-12-09 | Таб 2: чекбокс «выделить / снять все» в `<th>` столбца чекбоксов (+`indeterminate`, синхронизация на `draw`) | `restr_4 copy/tabs/dognet-docview-edit(restr_4)-tab2_kalplans.php` | `notes/20261209.3.md` |
| 2026-12-09 | Таб 3 «Счета-фактуры»: чекбоксы в первом столбце, сумма отмеченных под таблицей, «выделить / снять все» (только в `restr_4 copy`, ждёт переноса) | `restr_4 copy/tabs/dognet-docview-edit(restr_4)-tab3_kalplanchf.php` | `notes/20261209.4.md` |
| 2026-12-09 | Таб 3: чекбокс над таблицей «вывести все записи без разбивки на страницы» (`page.len(-1)` / возврат 5) | `restr_4 copy/tabs/dognet-docview-edit(restr_4)-tab3_kalplanchf.php` | `notes/20261209.5.md` |
| 2026-12-09 | Таб 3: `dataTables_length` прижат вправо (`float: right`), исправлена пропущенная запятая после `lengthMenu`, галочка «вывести все» синхронизирована с длиной страницы; перенос в `restr_4`, коммит `1241b2b`, push | `restr_4/tabs/dognet-docview-edit(restr_4)-tab3_kalplanchf.php` | `notes/20261209.6.md` |
| 2026-12-09 | Свёрнута работа: коммиты `f05bf4d` (ширины колонок таба 2 в CSS), `f0043dc` (форматирование `dognet-docview.php` + заглушка в ветке edit), `72962c4` (рекомендация расширения), журнал `.clinerules`; всё запушено | `dognet-docview.php`, `restr_4/tabs/css/docview-edit-tab2_kalplans.css`, `.vscode/extensions.json`, `.clinerules/` | `notes/20261209.7.md` |
| 2026-12-10 | `/sync-start`: HANDOFF сверен с рабочей копией — исправлены путь и состав untracked-песочницы (`docview-details/restr_4 copy`, 101 файл, md5 совпадают с `restr_4`), зафиксированы устаревшие `* copy.php` в `restr_4` (7 отслеживаемых файлов, не актуальны) | `.clinerules/CHANGELOG.md`, `.clinerules/notes/20261210.1.md` | `notes/20261210.1.md` |
| 2026-12-10 | Карточка договора, таб «Выполнение»: кнопка «Экспорт в Excel» под `#docview-details-tab2` + обработчик `tabs/process/dognet-docview-details-tab2_progress-export-xlsx.php` (PHPExcel из `_PHPOffice/vendor/autoload.php`, `.xlsx` в поток, данные пересчитываются как в табе) — в песочнице `restr_4 copy` | `restr_4 copy/tabs/dognet-docview-details(restr_4)-tab2_progress.php`, `restr_4 copy/tabs/process/dognet-docview-details-tab2_progress-export-xlsx.php`, `restr_4 copy/tabs/dognet-docview-details(restr_4)-tab2.php` | `notes/20261210.2.md` |
| 2026-12-10 | Экспорт таба 2: исправлен 404 — URL кнопки строится от `__DIR__` таба (абсолютный `/dognet/php/…/tabs/process/…` с `%20` вместо пробела), а не относительно страницы (через роутер `/dognet/dognet-docview.php` путь ломался) | `restr_4 copy/tabs/dognet-docview-details(restr_4)-tab2_progress.php` | `notes/20261210.3.md` |
| 2026-12-10 | Экспорт таба 2: кнопка открывается в новой вкладке (`target="_blank"`), из шапки xlsx убран вывод валюты (осталось `Сформировано: дата`), у таблицы в файле — полужирная внешняя рамка (`getOutline()` + `BORDER_MEDIUM`) | `restr_4 copy/tabs/dognet-docview-details(restr_4)-tab2_progress.php`, `restr_4 copy/tabs/process/dognet-docview-details-tab2_progress-export-xlsx.php` | `notes/20261210.4.md` |
| 2026-12-10 | Экспорт таба 2: границы в xlsx переведены на `applyFromArray()` — тонкая сетка внутри (вертикальные + горизонтальные) и внешняя рамка; прежний вариант через `getAllBorders()/getOutline()` в этой сборке PHPExcel сводился к жирным вертикальным линиям. Проверено чтением стилей по 8 ячейкам | `restr_4 copy/tabs/process/dognet-docview-details-tab2_progress-export-xlsx.php` | `notes/20261210.5.md` |
| 2026-12-10 | Экспорт таба «Выполнение» перенесён в `restr_4` (блок кнопки вставлен в исходное форматирование, без шума автоформата песочницы), временная ветка роутера откачена, песочница `restr_4 copy/` удалена; коммит `86b8956`, push | `restr_4/tabs/dognet-docview-details(restr_4)-tab2_progress.php`, `restr_4/tabs/process/dognet-docview-details-tab2_progress-export-xlsx.php` | `notes/20261210.6.md` |

> Сноска: пути вида `restr_4 copy/tabs/…` в строках за 2026-12-09 — историческая запись того,
> где велась работа. Каталога `docview-edit/restr_4 copy/` сейчас нет: untracked-песочница
> находится в `docview-details/restr_4 copy/`, а в `docview-edit/restr_4/tabs/` лежат только
> устаревшие `* copy.php` (см. `notes/20261210.1.md`).

