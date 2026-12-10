import os
from pptx import Presentation
from pptx.util import Inches, Pt
from pptx.dml.color import RGBColor
from pptx.enum.text import PP_ALIGN, MSO_ANCHOR
from pptx.enum.shapes import MSO_SHAPE

def create_deck():
    prs = Presentation()
    prs.slide_width = Inches(13.333)
    prs.slide_height = Inches(7.5)

    # Palette
    C_BG = RGBColor(248, 250, 252)        # Light background #F8FAFC
    C_PRIMARY = RGBColor(15, 76, 129)     # Deep medical blue #0F4C81
    C_ACCENT = RGBColor(14, 165, 233)     # Cyan/Teal #0EA5E9
    C_DARK = RGBColor(30, 41, 59)         # Dark slate #1E293B
    C_TEXT_MUTED = RGBColor(100, 116, 139)# Gray #64748B
    C_WHITE = RGBColor(255, 255, 255)
    C_CARD_BG = RGBColor(255, 255, 255)
    C_BORDER = RGBColor(226, 232, 240)
    C_TOTAL_BG = RGBColor(238, 246, 255)

    blank_layout = prs.slide_layouts[6]

    def add_header(slide, title, category="ПРОЕКТ ПО ЭКОНОМИКЕ • СМЕТА РАЗРАБОТКИ"):
        # Header category
        cat_box = slide.shapes.add_textbox(Inches(0.8), Inches(0.4), Inches(11.7), Inches(0.4))
        tf_cat = cat_box.text_frame
        tf_cat.word_wrap = True
        p_cat = tf_cat.paragraphs[0]
        p_cat.text = category.upper()
        p_cat.font.size = Pt(11)
        p_cat.font.bold = True
        p_cat.font.color.rgb = C_ACCENT
        p_cat.font.name = "Arial"

        # Main title
        t_box = slide.shapes.add_textbox(Inches(0.8), Inches(0.7), Inches(11.7), Inches(0.6))
        tf_t = t_box.text_frame
        tf_t.word_wrap = True
        p_t = tf_t.paragraphs[0]
        p_t.text = title
        p_t.font.size = Pt(22)
        p_t.font.bold = True
        p_t.font.color.rgb = C_PRIMARY
        p_t.font.name = "Arial"

        # Accent bar
        line = slide.shapes.add_shape(MSO_SHAPE.RECTANGLE, Inches(0.8), Inches(1.35), Inches(11.733), Inches(0.02))
        line.fill.solid()
        line.fill.fore_color.rgb = C_BORDER
        line.line.color.rgb = C_BORDER

    def style_table(table, header_bg=C_PRIMARY, row_bg=C_WHITE, alt_bg=RGBColor(248, 250, 252)):
        for row_idx, row in enumerate(table.rows):
            for cell in row.cells:
                cell.vertical_anchor = MSO_ANCHOR.MIDDLE
                if row_idx == 0:
                    cell.fill.solid()
                    cell.fill.fore_color.rgb = header_bg
                    for p in cell.text_frame.paragraphs:
                        p.font.bold = True
                        p.font.color.rgb = C_WHITE
                        p.font.size = Pt(11)
                        p.font.name = "Arial"
                else:
                    cell.fill.solid()
                    cell.fill.fore_color.rgb = alt_bg if row_idx % 2 == 1 else row_bg
                    for p in cell.text_frame.paragraphs:
                        p.font.size = Pt(10)
                        p.font.color.rgb = C_DARK
                        p.font.name = "Arial"

    # ==========================================
    # SLIDE 1: Title Slide
    # ==========================================
    s1 = prs.slides.add_slide(blank_layout)
    # Background full color
    bg1 = s1.shapes.add_shape(MSO_SHAPE.RECTANGLE, 0, 0, Inches(13.333), Inches(7.5))
    bg1.fill.solid()
    bg1.fill.fore_color.rgb = C_PRIMARY
    bg1.line.color.rgb = C_PRIMARY

    # Accent decorative badge
    badge = s1.shapes.add_shape(MSO_SHAPE.ROUNDED_RECTANGLE, Inches(1.2), Inches(1.2), Inches(3.8), Inches(0.5))
    badge.fill.solid()
    badge.fill.fore_color.rgb = RGBColor(26, 95, 158)
    badge.line.color.rgb = C_ACCENT
    tf_b = badge.text_frame
    p_b = tf_b.paragraphs[0]
    p_b.text = "ЭКОНОМИЧЕСКИЙ РАСЧЁТ • IT-ПРОЕКТ"
    p_b.font.size = Pt(11)
    p_b.font.bold = True
    p_b.font.color.rgb = C_WHITE
    p_b.font.name = "Arial"

    # Title
    t_box = s1.shapes.add_textbox(Inches(1.2), Inches(1.9), Inches(10.5), Inches(2.2))
    tf = t_box.text_frame
    tf.word_wrap = True
    p1 = tf.paragraphs[0]
    p1.text = "СМЕТА И РАСЧЁТ СЕБЕСТОИМОСТИ"
    p1.font.size = Pt(36)
    p1.font.bold = True
    p1.font.color.rgb = C_WHITE
    p1.font.name = "Arial"
    
    p2 = tf.add_paragraph()
    p2.text = "Разработка информационного веб-сайта и панели управления для медицинской организации «АРТ-МЕДИКА»"
    p2.font.size = Pt(18)
    p2.font.color.rgb = RGBColor(203, 213, 225)
    p2.font.name = "Arial"

    # Big KPI Cards on title slide
    kpis = [
        ("Срок проекта", "3 месяца", "Календарный цикл разработки"),
        ("Состав команды", "8 специалистов", "Полный цикл от ТЗ до DevOps"),
        ("Расчётная себестоимость", "2 132 020 ₽", "С учётом резерва 10% на риски")
    ]
    for i, (k_t, k_val, k_sub) in enumerate(kpis):
        x = Inches(1.2 + i * 3.75)
        k_card = s1.shapes.add_shape(MSO_SHAPE.ROUNDED_RECTANGLE, x, Inches(4.5), Inches(3.5), Inches(1.8))
        k_card.fill.solid()
        k_card.fill.fore_color.rgb = RGBColor(23, 85, 142)
        k_card.line.color.rgb = RGBColor(45, 115, 180)
        tf_k = k_card.text_frame
        tf_k.word_wrap = True
        
        p = tf_k.paragraphs[0]
        p.text = k_t.upper()
        p.font.size = Pt(10)
        p.font.bold = True
        p.font.color.rgb = C_ACCENT
        p.font.name = "Arial"
        
        p = tf_k.add_paragraph()
        p.text = k_val
        p.font.size = Pt(22)
        p.font.bold = True
        p.font.color.rgb = C_WHITE
        p.font.name = "Arial"

        p = tf_k.add_paragraph()
        p.text = k_sub
        p.font.size = Pt(10)
        p.font.color.rgb = RGBColor(203, 213, 225)
        p.font.name = "Arial"

    # ==========================================
    # SLIDE 2: Паспорт проекта и Технологический стек
    # ==========================================
    s2 = prs.slides.add_slide(blank_layout)
    add_header(s2, "Паспорт проекта и технологический стек")

    # Left card: Параметры проекта
    c_left = s2.shapes.add_shape(MSO_SHAPE.ROUNDED_RECTANGLE, Inches(0.8), Inches(1.6), Inches(5.6), Inches(5.2))
    c_left.fill.solid()
    c_left.fill.fore_color.rgb = C_WHITE
    c_left.line.color.rgb = C_BORDER
    tf_l = c_left.text_frame
    tf_l.word_wrap = True
    
    p = tf_l.paragraphs[0]
    p.text = "ОБЩИЕ ПАРАМЕТРЫ ПРОЕКТА"
    p.font.size = Pt(13)
    p.font.bold = True
    p.font.color.rgb = C_PRIMARY

    params = [
        ("Объект разработки:", "Официальный сайт и административная панель медицинской клиники «АРТ-МЕДИКА»"),
        ("Период разработки:", "3 месяца (12 рабочих недель, ~66 рабочих дней)"),
        ("Цель проекта:", "Предоставление пациентам полной информации об услугах, врачах, ценах, акциях и онлайн-запись, а также удобный инструментарий контент-менеджмента для клиники"),
        ("Формат команды:", "Кросс-функциональная проектная команда из 8 специалистов"),
        ("Формирование бюджета:", "Постатейный расчёт прямых и косвенных расходов с отчислениями и резервированием")
    ]
    for lbl, val in params:
        p = tf_l.add_paragraph()
        p.text = f"• {lbl} {val}"
        p.font.size = Pt(11)
        p.font.color.rgb = C_DARK
        p.space_before = Pt(8)

    # Right card: Технологический стек
    c_right = s2.shapes.add_shape(MSO_SHAPE.ROUNDED_RECTANGLE, Inches(6.8), Inches(1.6), Inches(5.7), Inches(5.2))
    c_right.fill.solid()
    c_right.fill.fore_color.rgb = C_WHITE
    c_right.line.color.rgb = C_BORDER
    tf_r = c_right.text_frame
    tf_r.word_wrap = True
    
    p = tf_r.paragraphs[0]
    p.text = "ТЕХНОЛОГИЧЕСКИЙ СТЕК"
    p.font.size = Pt(13)
    p.font.bold = True
    p.font.color.rgb = C_PRIMARY

    stack = [
        ("Backend:", "PHP 8.2+, фреймворк Laravel (надежность, безопасность, гибкая архитектура)"),
        ("Админ-панель:", "Filament v3/v4 (быстрое построение CRUD-интерфейсов, таблиц и форм)"),
        ("Frontend:", "Laravel Blade, HTML5, CSS3, JavaScript / Alpine.js (высокая скорость загрузки)"),
        ("База данных:", "MySQL 8.0 (реляционная СУБД, поддержка внешних ключей и индексов)"),
        ("Инфраструктура:", "Linux VPS (Ubuntu Server, Nginx), SSL Let's Encrypt (HTTPS), домен .RU"),
        ("Экономический плюс стека:", "Использование open-source решений без ежемесячной платы за лицензии СУБД и фреймворков")
    ]
    for lbl, val in stack:
        p = tf_r.add_paragraph()
        p.text = f"• {lbl} {val}"
        p.font.size = Pt(11)
        p.font.color.rgb = C_DARK
        p.space_before = Pt(8)

    # ==========================================
    # SLIDE 3: Структура команды и ФОТ
    # ==========================================
    s3 = prs.slides.add_slide(blank_layout)
    add_header(s3, "2.1. Состав проектной команды и заработная плата")

    # Table of team
    rows = 10
    cols = 4
    t_shape = s3.shapes.add_table(rows, cols, Inches(0.8), Inches(1.6), Inches(8.5), Inches(5.2))
    table = t_shape.table
    table.columns[0].width = Inches(3.7)
    table.columns[1].width = Inches(1.6)
    table.columns[2].width = Inches(1.6)
    table.columns[3].width = Inches(1.6)

    team_data = [
        ["Должность", "Зарплата / мес.", "Занятость", "Стоимость"],
        ["Project Manager (руководитель проекта)", "150 000 ₽", "1,05 мес.", "157 500 ₽"],
        ["Системный аналитик", "140 000 ₽", "0,375 мес.", "52 500 ₽"],
        ["UI/UX-дизайнер", "130 000 ₽", "0,5 мес.", "65 000 ₽"],
        ["Backend-разработчик Laravel", "180 000 ₽", "3,0 мес.", "540 000 ₽"],
        ["Frontend-разработчик", "160 000 ₽", "1,875 мес.", "300 000 ₽"],
        ["QA-тестировщик", "120 000 ₽", "0,75 мес.", "90 000 ₽"],
        ["DevOps-инженер", "180 000 ₽", "0,2 мес.", "36 000 ₽"],
        ["Специалист по базам данных и миграции", "140 000 ₽", "0,5 мес.", "70 000 ₽"],
        ["ИТОГО ПО ЗАРПЛАТЕ", "—", "—", "1 311 000 ₽"]
    ]

    for r_idx, r_val in enumerate(team_data):
        for c_idx, c_val in enumerate(r_val):
            cell = table.cell(r_idx, c_idx)
            cell.text = c_val
            p = cell.text_frame.paragraphs[0]
            if c_idx > 0:
                p.alignment = PP_ALIGN.RIGHT

    style_table(table)
    # Highlight total row
    for c_idx in range(cols):
        cell = table.cell(rows-1, c_idx)
        cell.fill.solid()
        cell.fill.fore_color.rgb = C_TOTAL_BG
        for p in cell.text_frame.paragraphs:
            p.font.bold = True
            p.font.color.rgb = C_PRIMARY

    # Right side comment
    c_note = s3.shapes.add_shape(MSO_SHAPE.ROUNDED_RECTANGLE, Inches(9.6), Inches(1.6), Inches(2.9), Inches(5.2))
    c_note.fill.solid()
    c_note.fill.fore_color.rgb = C_WHITE
    c_note.line.color.rgb = C_BORDER
    tf_n = c_note.text_frame
    tf_n.word_wrap = True
    p = tf_n.paragraphs[0]
    p.text = "ОСОБЕННОСТИ РАСЧЁТА"
    p.font.size = Pt(12)
    p.font.bold = True
    p.font.color.rgb = C_PRIMARY

    notes = [
        "Неполная занятость специалистов обусловлена поэтапностью работ (дизайн в начале, QA на финише).",
        "Backend-разработчик загружен на 100% на протяжении всех 3 месяцев.",
        "ФОТ составляет наибольшую долю в себестоимости разработки IT-продукта (более 60%)."
    ]
    for n in notes:
        p = tf_n.add_paragraph()
        p.text = f"• {n}"
        p.font.size = Pt(10)
        p.font.color.rgb = C_DARK
        p.space_before = Pt(10)

    # ==========================================
    # SLIDE 4: Страховые взносы и персонал
    # ==========================================
    s4 = prs.slides.add_slide(blank_layout)
    add_header(s4, "2.2. Страховые взносы работодателя и совокупные расходы на персонал")

    # Formula Card
    f_card = s4.shapes.add_shape(MSO_SHAPE.ROUNDED_RECTANGLE, Inches(0.8), Inches(1.6), Inches(11.7), Inches(1.6))
    f_card.fill.solid()
    f_card.fill.fore_color.rgb = C_TOTAL_BG
    f_card.line.color.rgb = C_ACCENT
    tf_f = f_card.text_frame
    tf_f.word_wrap = True
    p = tf_f.paragraphs[0]
    p.text = "МЕТОДИКА РАСЧЁТА ВЗНОСОВ РАБОТОДАТЕЛЯ"
    p.font.size = Pt(12)
    p.font.bold = True
    p.font.color.rgb = C_PRIMARY
    
    p = tf_f.add_paragraph()
    p.text = "1 311 000 ₽ (ФОТ) × 30% (единый тариф страховых взносов) = 393 300 ₽"
    p.font.size = Pt(18)
    p.font.bold = True
    p.font.color.rgb = C_PRIMARY
    p.space_before = Pt(6)

    p = tf_f.add_paragraph()
    p.text = "В соответствии с законодательством РФ работодатель уплачивает страховые взносы в Социальный фонд России (пенсионное, медицинское и социальное страхование). Расчёт произведён по базовой ставке 30%."
    p.font.size = Pt(10)
    p.font.color.rgb = C_DARK
    p.space_before = Pt(4)

    # Summary table
    t_shape = s4.shapes.add_table(4, 3, Inches(0.8), Inches(3.5), Inches(11.7), Inches(2.2))
    table = t_shape.table
    table.columns[0].width = Inches(5.5)
    table.columns[1].width = Inches(3.2)
    table.columns[2].width = Inches(3.0)

    pers_data = [
        ["Статья затрат", "Экономическое обоснование", "Сумма"],
        ["Заработная плата сотрудников (ФОТ)", "Оплата труда 8 участников команды за 3 месяца", "1 311 000 ₽"],
        ["Страховые взносы работодателя (30%)", "Обязательные отчисления в СФР и ФОМС", "393 300 ₽"],
        ["ИТОГО РАСХОДЫ НА ПЕРСОНАЛ", "Прямые расходы на человеческие ресурсы", "1 704 300 ₽"]
    ]
    for r_idx, r_val in enumerate(pers_data):
        for c_idx, c_val in enumerate(r_val):
            cell = table.cell(r_idx, c_idx)
            cell.text = c_val
            p = cell.text_frame.paragraphs[0]
            if c_idx == 2:
                p.alignment = PP_ALIGN.RIGHT

    style_table(table)
    for c_idx in range(3):
        cell = table.cell(3, c_idx)
        cell.fill.solid()
        cell.fill.fore_color.rgb = C_TOTAL_BG
        for p in cell.text_frame.paragraphs:
            p.font.bold = True
            p.font.color.rgb = C_PRIMARY

    # KPI Banner below
    k_card = s4.shapes.add_shape(MSO_SHAPE.ROUNDED_RECTANGLE, Inches(0.8), Inches(6.0), Inches(11.7), Inches(0.8))
    k_card.fill.solid()
    k_card.fill.fore_color.rgb = C_PRIMARY
    k_card.line.color.rgb = C_PRIMARY
    tf_k = k_card.text_frame
    p = tf_k.paragraphs[0]
    p.text = "Доля расходов на персонал составляет 80,0% от полной себестоимости проекта"
    p.font.size = Pt(13)
    p.font.bold = True
    p.font.color.rgb = C_WHITE
    p.alignment = PP_ALIGN.CENTER

    # ==========================================
    # SLIDE 5: Расходы на офис и инфраструктуру
    # ==========================================
    s5 = prs.slides.add_slide(blank_layout)
    add_header(s5, "3. Расходы на офис и коммунальное обслуживание")

    # Card 1: Аренда
    c1 = s5.shapes.add_shape(MSO_SHAPE.ROUNDED_RECTANGLE, Inches(0.8), Inches(1.6), Inches(5.6), Inches(2.4))
    c1.fill.solid()
    c1.fill.fore_color.rgb = C_WHITE
    c1.line.color.rgb = C_BORDER
    tf = c1.text_frame
    tf.word_wrap = True
    p = tf.paragraphs[0]
    p.text = "3.1. АРЕНДА ОФИСА"
    p.font.bold = True
    p.font.size = Pt(12)
    p.font.color.rgb = C_PRIMARY
    p = tf.add_paragraph()
    p.text = "• Стоимость аренды помещения: 50 000 ₽ / месяц\n• За 3 месяца: 50 000 × 3 = 150 000 ₽\n• Доля проекта в загрузке офиса: 60%\n• Итого относится на проект: 90 000 ₽"
    p.font.size = Pt(11)
    p.font.color.rgb = C_DARK
    p.space_before = Pt(6)

    # Card 2: Коммуналка
    c2 = s5.shapes.add_shape(MSO_SHAPE.ROUNDED_RECTANGLE, Inches(6.8), Inches(1.6), Inches(5.7), Inches(2.4))
    c2.fill.solid()
    c2.fill.fore_color.rgb = C_WHITE
    c2.line.color.rgb = C_BORDER
    tf = c2.text_frame
    tf.word_wrap = True
    p = tf.paragraphs[0]
    p.text = "3.2. КОММУНАЛЬНЫЕ УСЛУГИ"
    p.font.bold = True
    p.font.size = Pt(12)
    p.font.color.rgb = C_PRIMARY
    p = tf.add_paragraph()
    p.text = "• Водоснабжение: 500 ₽/мес × 3 = 1 500 ₽\n• Отопление: 1 000 ₽/мес × 3 = 3 000 ₽\n• Вывоз мусора и эксплуатация: 500 ₽/мес × 3 = 1 500 ₽\n• Электроэнергия (освещение/общая): 3 000 ₽/мес × 3 = 9 000 ₽\n• Итого коммунальные платежи: 15 000 ₽"
    p.font.size = Pt(11)
    p.font.color.rgb = C_DARK
    p.space_before = Pt(4)

    # Bottom Table: Итоги по офису
    t_shape = s5.shapes.add_table(6, 3, Inches(0.8), Inches(4.2), Inches(11.7), Inches(2.6))
    table = t_shape.table
    table.columns[0].width = Inches(5.5)
    table.columns[1].width = Inches(3.2)
    table.columns[2].width = Inches(3.0)

    off_data = [
        ["Статья расходов офиса", "Расчётный период", "Сумма за 3 месяца"],
        ["Аренда помещения (60% доля проекта)", "3 месяца", "90 000 ₽"],
        ["Коммунальные услуги", "3 месяца", "15 000 ₽"],
        ["Высокоскоростной корпоративный интернет", "2 000 ₽ / мес × 3", "6 000 ₽"],
        ["Уборка и бытовое обслуживание рабочих мест", "Клининг + расходники", "15 000 ₽"],
        ["ИТОГО РАСХОДЫ НА ОФИС", "Косвенные инфраструктурные затраты", "126 000 ₽"]
    ]
    for r_idx, r_val in enumerate(off_data):
        for c_idx, c_val in enumerate(r_val):
            cell = table.cell(r_idx, c_idx)
            cell.text = c_val
            p = cell.text_frame.paragraphs[0]
            if c_idx == 2:
                p.alignment = PP_ALIGN.RIGHT

    style_table(table)
    for c_idx in range(3):
        cell = table.cell(5, c_idx)
        cell.fill.solid()
        cell.fill.fore_color.rgb = C_TOTAL_BG
        for p in cell.text_frame.paragraphs:
            p.font.bold = True
            p.font.color.rgb = C_PRIMARY

    # ==========================================
    # SLIDE 6: Оборудование, электроэнергия, амортизация
    # ==========================================
    s6 = prs.slides.add_slide(blank_layout)
    add_header(s6, "4. Электроэнергия, парк оборудования и амортизация")

    # Left: Электроэнергия
    c_pwr = s6.shapes.add_shape(MSO_SHAPE.ROUNDED_RECTANGLE, Inches(0.8), Inches(1.6), Inches(4.5), Inches(5.2))
    c_pwr.fill.solid()
    c_pwr.fill.fore_color.rgb = C_WHITE
    c_pwr.line.color.rgb = C_BORDER
    tf = c_pwr.text_frame
    tf.word_wrap = True
    p = tf.paragraphs[0]
    p.text = "РАСЧЁТ ЭЛЕКТРОЭНЕРГИИ"
    p.font.bold = True
    p.font.size = Pt(12)
    p.font.color.rgb = C_PRIMARY

    p_lines = [
        "Одновременная работа: 5 сотрудников",
        "Мощность рабочего места: 200 Вт (0,2 кВт)",
        "Суммарная нагрузка: 0,2 кВт × 5 = 1,0 кВт",
        "График: 8 ч/день, 22 рабочих дня/мес",
        "Расход за 3 мес: 1 × 8 × 22 × 3 = 528 кВт·ч",
        "Тариф электроэнергии: 10 ₽ / кВт·ч",
        "Прямой расход: 528 × 10 = 5 280 ₽",
        "С учётом сетевого оборудования и роутеров округляется до 6 000 ₽"
    ]
    for line in p_lines:
        p = tf.add_paragraph()
        p.text = f"• {line}"
        p.font.size = Pt(10)
        p.font.color.rgb = C_DARK
        p.space_before = Pt(6)

    # Right: Оборудование и амортизация
    t_shape = s6.shapes.add_table(6, 4, Inches(5.6), Inches(1.6), Inches(6.9), Inches(2.8))
    table = t_shape.table
    table.columns[0].width = Inches(2.7)
    table.columns[1].width = Inches(1.2)
    table.columns[2].width = Inches(1.5)
    table.columns[3].width = Inches(1.5)

    eq_data = [
        ["Оборудование", "Кол-во", "Цена за ед.", "Общая сумма"],
        ["Рабочие компьютеры", "5 шт.", "100 000 ₽", "500 000 ₽"],
        ["Мониторы 27\"", "5 шт.", "20 000 ₽", "100 000 ₽"],
        ["Клавиатуры и мыши", "5 компл.", "3 000 ₽", "15 000 ₽"],
        ["Сетевое оборудование", "1 компл.", "15 000 ₽", "15 000 ₽"],
        ["ИТОГО СТОИМОСТЬ ПАРКА", "—", "—", "630 000 ₽"]
    ]
    for r_idx, r_val in enumerate(eq_data):
        for c_idx, c_val in enumerate(r_val):
            cell = table.cell(r_idx, c_idx)
            cell.text = c_val
            p = cell.text_frame.paragraphs[0]
            if c_idx >= 1:
                p.alignment = PP_ALIGN.RIGHT

    style_table(table)
    for c_idx in range(4):
        cell = table.cell(5, c_idx)
        cell.fill.solid()
        cell.fill.fore_color.rgb = C_TOTAL_BG
        for p in cell.text_frame.paragraphs:
            p.font.bold = True
            p.font.color.rgb = C_PRIMARY

    # Formula Card for Amortization
    c_amort = s6.shapes.add_shape(MSO_SHAPE.ROUNDED_RECTANGLE, Inches(5.6), Inches(4.6), Inches(6.9), Inches(2.2))
    c_amort.fill.solid()
    c_amort.fill.fore_color.rgb = C_TOTAL_BG
    c_amort.line.color.rgb = C_ACCENT
    tf = c_amort.text_frame
    tf.word_wrap = True
    p = tf.paragraphs[0]
    p.text = "МЕТОД ЛИНЕЙНОЙ АМОРТИЗАЦИИ"
    p.font.bold = True
    p.font.size = Pt(12)
    p.font.color.rgb = C_PRIMARY
    
    p = tf.add_paragraph()
    p.text = "630 000 ₽ / 36 мес. × 3 мес. проекта = 52 500 ₽"
    p.font.size = Pt(16)
    p.font.bold = True
    p.font.color.rgb = C_PRIMARY
    p.space_before = Pt(4)

    p = tf.add_paragraph()
    p.text = "• Нормативный срок полезного использования компьютерной техники: 3 года (36 месяцев).\n• За 3 месяца разработки проект переносит на себестоимость 52 500 ₽ износа оборудования."
    p.font.size = Pt(10)
    p.font.color.rgb = C_DARK
    p.space_before = Pt(4)

    # ==========================================
    # SLIDE 7: Программное обеспечение и лицензии
    # ==========================================
    s7 = prs.slides.add_slide(blank_layout)
    add_header(s7, "5. Программное обеспечение, лицензии и подписки")

    t_shape = s7.shapes.add_table(13, 3, Inches(0.8), Inches(1.6), Inches(8.3), Inches(5.2))
    table = t_shape.table
    table.columns[0].width = Inches(2.8)
    table.columns[1].width = Inches(4.0)
    table.columns[2].width = Inches(1.5)

    sw_data = [
        ["Программа / Инструмент", "Назначение в проекте", "Стоимость за 3 мес."],
        ["Visual Studio Code", "Среда разработки frontend и backend", "0 ₽ (Open Source)"],
        ["PHP 8.2+", "Серверный язык программирования", "0 ₽ (Open Source)"],
        ["Laravel Framework", "Архитектурная основа веб-приложения", "0 ₽ (Open Source)"],
        ["Filament Admin", "Административная панель клиники", "0 ₽ (Open Source)"],
        ["MySQL Community", "Реляционная система управления базами данных", "0 ₽ (Open Source)"],
        ["Composer", "Менеджер пакетов и библиотек PHP", "0 ₽ (Open Source)"],
        ["Node.js / Vite", "Инструменты сборки стилей и скриптов", "0 ₽ (Open Source)"],
        ["Git", "Система распределенного контроля версий", "0 ₽ (Open Source)"],
        ["GitHub Team", "Облачный репозиторий и CI/CD", "0–3 000 ₽"],
        ["Figma Professional", "Прототипирование и UI/UX макеты", "0–5 000 ₽"],
        ["IDE (PhpStorm / JetBrains)", "Специализированная среда разработки", "0–15 000 ₽"],
        ["ЗАКЛАДЫВАЕМЫЙ БЮДЖЕТ", "Платные подписки, облачные утилиты и сервисы", "20 000 ₽"]
    ]

    for r_idx, r_val in enumerate(sw_data):
        for c_idx, c_val in enumerate(r_val):
            cell = table.cell(r_idx, c_idx)
            cell.text = c_val
            p = cell.text_frame.paragraphs[0]
            if c_idx == 2:
                p.alignment = PP_ALIGN.RIGHT

    style_table(table)
    for c_idx in range(3):
        cell = table.cell(12, c_idx)
        cell.fill.solid()
        cell.fill.fore_color.rgb = C_TOTAL_BG
        for p in cell.text_frame.paragraphs:
            p.font.bold = True
            p.font.color.rgb = C_PRIMARY

    # Right Side Insight
    c_sw_right = s7.shapes.add_shape(MSO_SHAPE.ROUNDED_RECTANGLE, Inches(9.4), Inches(1.6), Inches(3.1), Inches(5.2))
    c_sw_right.fill.solid()
    c_sw_right.fill.fore_color.rgb = C_WHITE
    c_sw_right.line.color.rgb = C_BORDER
    tf = c_sw_right.text_frame
    tf.word_wrap = True
    p = tf.paragraphs[0]
    p.text = "ЭКОНОМИЧЕСКИЙ ВЫИГРЫШ"
    p.font.bold = True
    p.font.size = Pt(12)
    p.font.color.rgb = C_PRIMARY

    p_lines = [
        "Использование открытого стека (Open Source) сберегает от 150 000 ₽ до 400 000 ₽ по сравнению с коммерческими CMS и закрытыми СУБД (Oracle, MS SQL).",
        "Никаких регулярных лицензионных отчислений за каждого пользователя админки клиники.",
        "Заложенная сумма в 20 000 ₽ гарантирует доступ к командным инструментам Figma и облачному репозиторию без рисков блокировок."
    ]
    for line in p_lines:
        p = tf.add_paragraph()
        p.text = f"• {line}"
        p.font.size = Pt(10)
        p.font.color.rgb = C_DARK
        p.space_before = Pt(10)

    # ==========================================
    # SLIDE 8: Размещение сайта, VPS и домен
    # ==========================================
    s8 = prs.slides.add_slide(blank_layout)
    add_header(s8, "6. Размещение сайта, хостинг, домен и безопасность")

    # VPS Specs Card
    c_vps = s8.shapes.add_shape(MSO_SHAPE.ROUNDED_RECTANGLE, Inches(0.8), Inches(1.6), Inches(5.6), Inches(5.2))
    c_vps.fill.solid()
    c_vps.fill.fore_color.rgb = C_WHITE
    c_vps.line.color.rgb = C_BORDER
    tf = c_vps.text_frame
    tf.word_wrap = True
    p = tf.paragraphs[0]
    p.text = "КОНФИГУРАЦИЯ СЕРВЕРА (VPS)"
    p.font.bold = True
    p.font.size = Pt(12)
    p.font.color.rgb = C_PRIMARY

    specs = [
        ("Процессор:", "2–4 vCPU"),
        ("Память (RAM):", "4–8 GB"),
        ("Дисковое пространство:", "50–80 GB NVMe SSD"),
        ("Операционная система:", "Ubuntu Server LTS"),
        ("Веб-сервер:", "Nginx (reverse proxy, HTTP/2, SSL)"),
        ("База данных:", "MySQL 8.0 с оптимизацией пула буферов"),
        ("Стоимость аренды:", "3 000 ₽ / месяц (9 000 ₽ за 3 мес.)"),
        ("Назначение:", "Изолированное окружение под сайт, медиафайлы, очереди задач и БД")
    ]
    for lbl, val in specs:
        p = tf.add_paragraph()
        p.text = f"• {lbl} {val}"
        p.font.size = Pt(11)
        p.font.color.rgb = C_DARK
        p.space_before = Pt(6)

    # Deployment Table on Right
    t_shape = s8.shapes.add_table(7, 3, Inches(6.7), Inches(1.6), Inches(5.8), Inches(5.2))
    table = t_shape.table
    table.columns[0].width = Inches(2.7)
    table.columns[1].width = Inches(1.8)
    table.columns[2].width = Inches(1.3)

    dep_data = [
        ["Услуга / Ресурс", "Период / Условие", "Стоимость"],
        ["Регистрация домена .RU", "1 год (официальный регистратор)", "400 ₽"],
        ["Аренда VPS-сервера", "3 месяца разработки (3 000 ₽/мес)", "9 000 ₽"],
        ["Дополнительная настройка сервера", "Оптимизация производительности", "5 000 ₽"],
        ["SSL-сертификат Let’s Encrypt", "Автопродление, HTTPS шифрование", "0 ₽"],
        ["Резервное копирование", "Облачное хранилище бэкапов (1 000 ₽/мес)", "3 000 ₽"],
        ["ИТОГО РАЗМЕЩЕНИЕ", "Полная готовность к релизу", "17 400 ₽"]
    ]
    for r_idx, r_val in enumerate(dep_data):
        for c_idx, c_val in enumerate(r_val):
            cell = table.cell(r_idx, c_idx)
            cell.text = c_val
            p = cell.text_frame.paragraphs[0]
            if c_idx == 2:
                p.alignment = PP_ALIGN.RIGHT

    style_table(table)
    for c_idx in range(3):
        cell = table.cell(6, c_idx)
        cell.fill.solid()
        cell.fill.fore_color.rgb = C_TOTAL_BG
        for p in cell.text_frame.paragraphs:
            p.font.bold = True
            p.font.color.rgb = C_PRIMARY

    # ==========================================
    # SLIDE 9: Дополнительные расходы компании
    # ==========================================
    s9 = prs.slides.add_slide(blank_layout)
    add_header(s9, "7. Дополнительные и административные расходы")

    # Table
    t_shape = s9.shapes.add_table(7, 3, Inches(0.8), Inches(1.6), Inches(7.5), Inches(5.2))
    table = t_shape.table
    table.columns[0].width = Inches(3.2)
    table.columns[1].width = Inches(2.8)
    table.columns[2].width = Inches(1.5)

    add_data = [
        ["Статья расходов", "Содержание затрат", "За 3 месяца"],
        ["Корпоративная почта", "Почтовые ящики на домене клиники", "3 000 ₽"],
        ["Телефонная связь", "Компенсация мобильной связи сотрудников", "3 000 ₽"],
        ["Канцелярские принадлежности", "Бумага, документация, канцелярия", "2 000 ₽"],
        ["Организация рабочих встреч", "Митапы с заказчиком, кофе-брейки", "3 000 ₽"],
        ["Административные расходы", "Бухгалтерия, юридическое сопровождение", "10 000 ₽"],
        ["ИТОГО ДОПОЛНИТЕЛЬНЫЕ РАСХОДЫ", "Накладные расходы проекта", "21 000 ₽"]
    ]
    for r_idx, r_val in enumerate(add_data):
        for c_idx, c_val in enumerate(r_val):
            cell = table.cell(r_idx, c_idx)
            cell.text = c_val
            p = cell.text_frame.paragraphs[0]
            if c_idx == 2:
                p.alignment = PP_ALIGN.RIGHT

    style_table(table)
    for c_idx in range(3):
        cell = table.cell(6, c_idx)
        cell.fill.solid()
        cell.fill.fore_color.rgb = C_TOTAL_BG
        for p in cell.text_frame.paragraphs:
            p.font.bold = True
            p.font.color.rgb = C_PRIMARY

    # Right Side Description Card
    c_desc = s9.shapes.add_shape(MSO_SHAPE.ROUNDED_RECTANGLE, Inches(8.6), Inches(1.6), Inches(3.9), Inches(5.2))
    c_desc.fill.solid()
    c_desc.fill.fore_color.rgb = C_WHITE
    c_desc.line.color.rgb = C_BORDER
    tf = c_desc.text_frame
    tf.word_wrap = True
    p = tf.paragraphs[0]
    p.text = "НАЗНАЧЕНИЕ СТАТЕЙ"
    p.font.bold = True
    p.font.size = Pt(12)
    p.font.color.rgb = C_PRIMARY

    bullets = [
        "Корпоративная связь и почта обеспечивают согласование спринтов и официальный обмен протоколами с клиникой.",
        "Бухгалтерские и юридические расходы покрывают сопровождение договоров, актов приёма-передачи этапов и кадрового документооборота.",
        "Очные встречи позволяют оперативно утверждать интерфейсные решения и прототипы страниц клиники."
    ]
    for b in bullets:
        p = tf.add_paragraph()
        p.text = f"• {b}"
        p.font.size = Pt(11)
        p.font.color.rgb = C_DARK
        p.space_before = Pt(10)

    # ==========================================
    # SLIDE 10: Сводная таблица себестоимости (17 статей)
    # ==========================================
    s10 = prs.slides.add_slide(blank_layout)
    add_header(s10, "8. Сводная калькуляция промежуточной себестоимости (17 статей)")

    # 18 rows
    t_shape = s10.shapes.add_table(19, 3, Inches(0.8), Inches(1.5), Inches(11.733), Inches(5.4))
    table = t_shape.table
    table.columns[0].width = Inches(0.8)
    table.columns[1].width = Inches(8.5)
    table.columns[2].width = Inches(2.433)

    summary_items = [
        ["№", "Статья расходов", "Стоимость"],
        ["1", "Заработная плата сотрудников (ФОТ 8 специалистов)", "1 311 000 ₽"],
        ["2", "Страховые взносы работодателя (30% от ФОТ)", "393 300 ₽"],
        ["3", "Аренда офиса (доля проекта 60% за 3 мес.)", "90 000 ₽"],
        ["4", "Коммунальные услуги без электричества", "6 000 ₽"],
        ["5", "Электроэнергия (рабочие места и оборудование)", "6 000 ₽"],
        ["6", "Высокоскоростной интернет", "6 000 ₽"],
        ["7", "Уборка и обслуживание офиса", "15 000 ₽"],
        ["8", "Амортизация компьютерного оборудования (3 мес. из 36)", "52 500 ₽"],
        ["9", "Программное обеспечение и коммерческие лицензии", "20 000 ₽"],
        ["10", "Регистрация доменного имени (.RU на 1 год)", "400 ₽"],
        ["11", "Аренда VPS-сервера (3 месяца)", "9 000 ₽"],
        ["12", "Дополнительная техническая настройка сервера", "5 000 ₽"],
        ["13", "SSL-сертификат (Let's Encrypt)", "0 ₽"],
        ["14", "Резервное копирование данных (бэкапы)", "3 000 ₽"],
        ["15", "Электронная почта и телефонная связь", "6 000 ₽"],
        ["16", "Канцелярия и представительские расходы на встречи", "5 000 ₽"],
        ["17", "Административные и юридические расходы", "10 000 ₽"],
        ["—", "ПРОМЕЖУТОЧНАЯ СЕБЕСТОИМОСТЬ", "1 938 200 ₽"]
    ]

    for r_idx, r_val in enumerate(summary_items):
        for c_idx, c_val in enumerate(r_val):
            cell = table.cell(r_idx, c_idx)
            cell.text = c_val
            p = cell.text_frame.paragraphs[0]
            if c_idx == 0:
                p.alignment = PP_ALIGN.CENTER
            elif c_idx == 2:
                p.alignment = PP_ALIGN.RIGHT

    style_table(table)
    # Shrink font slightly so 19 rows fit smoothly
    for r_idx, row in enumerate(table.rows):
        for cell in row.cells:
            for p in cell.text_frame.paragraphs:
                p.font.size = Pt(8.5) if r_idx > 0 else Pt(9.5)

    for c_idx in range(3):
        cell = table.cell(18, c_idx)
        cell.fill.solid()
        cell.fill.fore_color.rgb = C_TOTAL_BG
        for p in cell.text_frame.paragraphs:
            p.font.bold = True
            p.font.color.rgb = C_PRIMARY
            p.font.size = Pt(10)

    # ==========================================
    # SLIDE 11: Резерв на риски и итоговая себестоимость
    # ==========================================
    s11 = prs.slides.add_slide(blank_layout)
    add_header(s11, "9. Резерв на непредвиденные расходы и полная себестоимость")

    # Left: Риски и резервирование
    c_risk = s11.shapes.add_shape(MSO_SHAPE.ROUNDED_RECTANGLE, Inches(0.8), Inches(1.6), Inches(5.6), Inches(5.2))
    c_risk.fill.solid()
    c_risk.fill.fore_color.rgb = C_WHITE
    c_risk.line.color.rgb = C_BORDER
    tf = c_risk.text_frame
    tf.word_wrap = True
    p = tf.paragraphs[0]
    p.text = "ФАКТОРЫ РИСКА И НЕПРЕДВИДЕННЫХ ЗАТРАТ"
    p.font.bold = True
    p.font.size = Pt(12)
    p.font.color.rgb = C_PRIMARY

    risks = [
        "Необходимость переработки отдельных страниц под медицинские регламенты",
        "Обнаружение ошибок и нестыковок в исходных медицинских прайс-листах",
        "Дополнительные требования клиники в процессе демонстрации спринтов",
        "Увеличение объёма регрессионного тестирования на смартфонах",
        "Сложности переноса архива отзывов и фотографий результатов операций",
        "Углублённая оптимизация базы данных и серверного кэширования",
        "Принятая ставка резервирования: 10% от промежуточной себестоимости"
    ]
    for r in risks:
        p = tf.add_paragraph()
        p.text = f"• {r}"
        p.font.size = Pt(10.5)
        p.font.color.rgb = C_DARK
        p.space_before = Pt(6)

    # Right: Итоговая таблица и KPI
    t_shape = s11.shapes.add_table(4, 2, Inches(6.8), Inches(1.6), Inches(5.7), Inches(2.3))
    table = t_shape.table
    table.columns[0].width = Inches(3.7)
    table.columns[1].width = Inches(2.0)

    tot_data = [
        ["Показатель", "Стоимость"],
        ["Основные расходы (17 статей)", "1 938 200 ₽"],
        ["Резерв на непредвиденные расходы (10%)", "193 820 ₽"],
        ["ПОЛНАЯ СЕБЕСТОИМОСТЬ ПРОЕКТА", "2 132 020 ₽"]
    ]
    for r_idx, r_val in enumerate(tot_data):
        for c_idx, c_val in enumerate(r_val):
            cell = table.cell(r_idx, c_idx)
            cell.text = c_val
            p = cell.text_frame.paragraphs[0]
            if c_idx == 1:
                p.alignment = PP_ALIGN.RIGHT

    style_table(table)
    for c_idx in range(2):
        cell = table.cell(3, c_idx)
        cell.fill.solid()
        cell.fill.fore_color.rgb = C_TOTAL_BG
        for p in cell.text_frame.paragraphs:
            p.font.bold = True
            p.font.color.rgb = C_PRIMARY

    # Bottom Big Total Card
    c_big = s11.shapes.add_shape(MSO_SHAPE.ROUNDED_RECTANGLE, Inches(6.8), Inches(4.2), Inches(5.7), Inches(2.6))
    c_big.fill.solid()
    c_big.fill.fore_color.rgb = C_PRIMARY
    c_big.line.color.rgb = C_PRIMARY
    tf = c_big.text_frame
    tf.word_wrap = True
    p = tf.paragraphs[0]
    p.text = "ИТОГОВАЯ СЕБЕСТОИМОСТЬ РАЗРАБОТКИ"
    p.font.bold = True
    p.font.size = Pt(11)
    p.font.color.rgb = C_ACCENT
    p.alignment = PP_ALIGN.CENTER
    
    p = tf.add_paragraph()
    p.text = "2 132 020 ₽"
    p.font.bold = True
    p.font.size = Pt(32)
    p.font.color.rgb = C_WHITE
    p.alignment = PP_ALIGN.CENTER
    p.space_before = Pt(6)

    p = tf.add_paragraph()
    p.text = "Важное экономическое примечание: данная сумма представляет собой расчётную внутреннюю себестоимость IT-компании. Для формирования коммерческого предложения к ней добавляются планируемая норма прибыли (маржа) и налоги (УСН/НДС)."
    p.font.size = Pt(10)
    p.font.color.rgb = RGBColor(226, 232, 240)
    p.alignment = PP_ALIGN.CENTER
    p.space_before = Pt(6)

    # ==========================================
    # SLIDE 12: Структура себестоимости и выводы
    # ==========================================
    s12 = prs.slides.add_slide(blank_layout)
    add_header(s12, "10. Экономический анализ структуры себестоимости и выводы")

    # 4 Block Columns for Cost Structure
    struct_blocks = [
        ("ФОТ и взносы", "1 704 300 ₽", "80,0%", "Ключевая составляющая интеллектуального IT-продукта"),
        ("Офис и среда", "126 000 ₽", "5,9%", "Аренда 60%, коммунальные услуги, клининг и связь"),
        ("Оборудование и ПО", "78 500 ₽", "3,7%", "Линейная амортизация компьютеров + подписки"),
        ("Хостинг, домен, прочее", "29 400 ₽", "1,4%", "VPS сервер, безопасность Let's Encrypt, бэкапы")
    ]

    for i, (b_title, b_val, b_pct, b_sub) in enumerate(struct_blocks):
        x = Inches(0.8 + i * 2.95)
        card = s12.shapes.add_shape(MSO_SHAPE.ROUNDED_RECTANGLE, x, Inches(1.6), Inches(2.8), Inches(2.2))
        card.fill.solid()
        card.fill.fore_color.rgb = C_WHITE
        card.line.color.rgb = C_BORDER
        tf = card.text_frame
        tf.word_wrap = True
        
        p = tf.paragraphs[0]
        p.text = b_title.upper()
        p.font.size = Pt(10)
        p.font.bold = True
        p.font.color.rgb = C_PRIMARY

        p = tf.add_paragraph()
        p.text = b_val
        p.font.size = Pt(18)
        p.font.bold = True
        p.font.color.rgb = C_DARK
        p.space_before = Pt(4)

        p = tf.add_paragraph()
        p.text = f"Доля: {b_pct}"
        p.font.size = Pt(13)
        p.font.bold = True
        p.font.color.rgb = C_ACCENT
        p.space_before = Pt(2)

        p = tf.add_paragraph()
        p.text = b_sub
        p.font.size = Pt(9.5)
        p.font.color.rgb = C_TEXT_MUTED
        p.space_before = Pt(4)

    # Key Economic Conclusions Card
    c_conc = s12.shapes.add_shape(MSO_SHAPE.ROUNDED_RECTANGLE, Inches(0.8), Inches(4.1), Inches(11.7), Inches(2.7))
    c_conc.fill.solid()
    c_conc.fill.fore_color.rgb = C_TOTAL_BG
    c_conc.line.color.rgb = C_ACCENT
    tf = c_conc.text_frame
    tf.word_wrap = True
    p = tf.paragraphs[0]
    p.text = "КЛЮЧЕВЫЕ ЭКОНОМИЧЕСКИЕ ВЫВОДЫ ПО ПРОЕКТУ"
    p.font.bold = True
    p.font.size = Pt(12)
    p.font.color.rgb = C_PRIMARY

    conclusions = [
        "1. Высокая наукоёмкость и трудоёмкость: разработка качественного сайта клиники на 80% состоит из стоимости труда квалифицированных специалистов и обязательных страховых отчислений.",
        "2. Эффективность архитектурного выбора: применение связки Laravel + Filament + MySQL минимизировало лицензионные издержки до нуля по ключевым компонентам системы.",
        "3. Финансовая устойчивость: заложенный 10% резерв (193 820 ₽) защищает бюджет от типичных рисков заказной разработки (доработки макетов, изменение прайс-листов, интеграционные задержки).",
        "4. База для ценообразования: при плановой рентабельности 20-30% рыночная контрактная стоимость проекта для клиники составит от 2,6 до 2,9 млн рублей без НДС."
    ]
    for c in conclusions:
        p = tf.add_paragraph()
        p.text = c
        p.font.size = Pt(10.5)
        p.font.color.rgb = C_DARK
        p.space_before = Pt(4)

    output_path = "/Users/nikitanesen/Documents/Учеба/Мухина/mememe/ART-MEDIC/Смета_проекта_АРТ-МЕДИКА.pptx"
    prs.save(output_path)
    print(f"Presentation saved successfully to: {output_path}")

if __name__ == "__main__":
    create_deck()
