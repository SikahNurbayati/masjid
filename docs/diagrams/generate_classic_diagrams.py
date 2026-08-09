from pathlib import Path
from PIL import Image, ImageDraw, ImageFont

OUT = Path(__file__).resolve().parent
W, H = 7000, 2900
BLACK = "#202020"
GRAY = "#D3D3D3"
LIGHT = "#F4F4F4"
WHITE = "#FFFFFF"
FONT = "/System/Library/Fonts/Supplemental/Arial.ttf"
BOLD = "/System/Library/Fonts/Supplemental/Arial Bold.ttf"


def f(size, bold=False):
    return ImageFont.truetype(BOLD if bold else FONT, size)


def txt(d, xy, value, size=22, bold=False, anchor=None):
    d.text(xy, value, fill=BLACK, font=f(size, bold), anchor=anchor)


def title(d, value, subtitle):
    txt(d, (W // 2, 80), value, 50, True, "ma")
    txt(d, (W // 2, 145), subtitle, 24, False, "ma")


def package(d, x, y, w, h, label):
    d.rectangle((x, y, x + w, y + h), fill=None, outline=BLACK, width=4)
    label_w = d.textlength(label, font=f(27, True)) + 48
    d.rectangle((x + 25, y - 20, x + 25 + label_w, y + 30), fill=WHITE)
    txt(d, (x + 49, y + 4), label, 27, True, "lm")


def uml_box(d, x, y, w, name, attrs, methods, stereotype=None):
    # Every UML class uses its measured content width. The supplied width is
    # only a legacy layout hint and must not create a large empty compartment.
    w = -w if w < 0 else natural_uml_width(d, name, attrs, methods, stereotype)
    head = 78 if stereotype else 62
    rh = 36
    attr_h = max(42, len(attrs) * rh + 18)
    method_h = max(42, len(methods) * rh + 18)
    h = head + attr_h + method_h
    d.rectangle((x, y, x + w, y + h), fill=WHITE, outline=BLACK, width=4)
    d.rectangle((x, y, x + w, y + head), fill=GRAY, outline=BLACK, width=4)
    if stereotype:
        # Centre the two-line class heading vertically inside its compartment.
        txt(d, (x + w / 2, y + 21), f"«{stereotype}»", 18, False, "mm")
        txt(d, (x + w / 2, y + 54), name, 25, True, "mm")
    else:
        txt(d, (x + w / 2, y + head / 2), name, 26, True, "mm")
    yy = y + head
    for row in attrs:
        yy += rh
        txt(d, (x + 18, yy - 13), row, 20)
    attr_end = y + head + attr_h
    d.line((x, attr_end, x + w, attr_end), fill=BLACK, width=3)
    yy = attr_end
    for row in methods:
        yy += rh
        txt(d, (x + 18, yy - 13), row, 20)
    return (x, y, x + w, y + h)


def entity_column_widths(d, name, fields):
    """Return column and total widths with enough padding for every label."""
    key_w = max(70, int(max(
        [d.textlength(key, font=f(18, True)) for key, _, _ in fields] + [0]
    )) + 30)
    field_w = max(185, int(max(
        [d.textlength(field, font=f(19, key == "PK")) for key, field, _ in fields] + [0]
    )) + 38)
    type_w = max(145, int(max(
        [d.textlength(typ, font=f(16)) for _, _, typ in fields] + [0]
    )) + 34)
    header_w = int(d.textlength(name.upper(), font=f(25))) + 54
    total_w = max(header_w, key_w + field_w + type_w)
    # If the header is wider, distribute the surplus without creating one huge column.
    surplus = total_w - (key_w + field_w + type_w)
    field_w += surplus // 2
    type_w += surplus - surplus // 2
    return key_w, field_w, type_w, total_w


def entity_box(d, x, y, w, name, fields):
    header, row_h = 58, 36
    key_w, field_w, type_w, natural_w = entity_column_widths(d, name, fields)
    # A caller may request more room, but never less than the measured content.
    w = max(w or 0, natural_w)
    extra = w - natural_w
    field_w += extra // 2
    type_w += extra - extra // 2
    h = header + len(fields) * row_h + 12
    d.rectangle((x, y, x + w, y + h), fill=WHITE, outline=BLACK, width=4)
    d.rectangle((x, y, x + w, y + header), fill=GRAY, outline=BLACK, width=4)
    txt(d, (x + w / 2, y + header / 2), name.upper(), 25, False, "mm")
    d.line((x + key_w, y + header, x + key_w, y + h), fill=BLACK, width=3)
    type_x = x + key_w + field_w
    d.line((type_x, y + header, type_x, y + h), fill=BLACK, width=2)
    for i, (key, field, typ) in enumerate(fields):
        cy = y + header + i * row_h + row_h / 2
        if i:
            d.line((x, y + header + i * row_h, x + w, y + header + i * row_h), fill="#B6B6B6", width=1)
        txt(d, (x + key_w / 2, cy), key, 18, True, "mm")
        txt(d, (x + key_w + 14, cy), field, 19, key == "PK", "lm")
        if key == "PK":
            tw = d.textlength(field, font=f(19, True))
            d.line((x + key_w + 14, cy + 12, x + key_w + 14 + tw, cy + 12), fill=BLACK, width=2)
        txt(d, (type_x + type_w - 14, cy), typ, 16, False, "rm")
    return (x, y, x + w, y + h)


def natural_entity_width(d, name, fields):
    """Fit table width to its header, longest attribute, and longest data type."""
    return entity_column_widths(d, name, fields)[3]


def natural_uml_width(d, name, attrs, methods, stereotype=None):
    labels = list(attrs) + list(methods) + [name]
    if stereotype:
        labels.append(f"«{stereotype}»")
    measured = [d.textlength(label, font=f(20)) for label in labels]
    measured.append(d.textlength(name, font=f(25, True)))
    return int(max(390, max(measured) + 58))


def place_entity_row(d, y, specs, gap=80):
    widths = [natural_entity_width(d, name, fields) for _, name, fields in specs]
    total = sum(widths) + gap * (len(specs) - 1)
    x = (W - total) // 2
    boxes = {}
    for (key, name, fields), width in zip(specs, widths):
        boxes[key] = entity_box(d, x, y, width, name, fields)
        x += width + gap
    return boxes


def side(box, where):
    if where == "left": return (box[0], (box[1] + box[3]) // 2)
    if where == "right": return (box[2], (box[1] + box[3]) // 2)
    if where == "top": return ((box[0] + box[2]) // 2, box[1])
    return ((box[0] + box[2]) // 2, box[3])


def dashed_line(d, pts):
    for a, b in zip(pts[:-1], pts[1:]):
        dx, dy = b[0] - a[0], b[1] - a[1]
        length = max(abs(dx), abs(dy))
        for off in range(0, length, 18):
            t1, t2 = off / length, min(off + 9, length) / length
            p1 = (int(a[0] + dx * t1), int(a[1] + dy * t1))
            p2 = (int(a[0] + dx * t2), int(a[1] + dy * t2))
            d.line((p1, p2), fill=BLACK, width=3)


def uml_dependency(d, source, target, source_side="right", target_side="left", via=None, label=None):
    a, b = side(source, source_side), side(target, target_side)
    if via is None:
        mid = ((a[0] + b[0]) // 2, a[1])
        pts = [a, mid, (mid[0], b[1]), b]
    else:
        pts = [a] + via + [b]
    dashed_line(d, pts)
    # Open UML dependency arrow.
    prev = pts[-2]
    if abs(prev[0] - b[0]) >= abs(prev[1] - b[1]):
        s = 1 if b[0] > prev[0] else -1
        d.line((b[0], b[1], b[0] - 18*s, b[1] - 11), fill=BLACK, width=3)
        d.line((b[0], b[1], b[0] - 18*s, b[1] + 11), fill=BLACK, width=3)
    else:
        s = 1 if b[1] > prev[1] else -1
        d.line((b[0], b[1], b[0] - 11, b[1] - 18*s), fill=BLACK, width=3)
        d.line((b[0], b[1], b[0] + 11, b[1] - 18*s), fill=BLACK, width=3)
    if label:
        txt(d, (pts[1][0] + 8, pts[1][1] - 18), label, 16)


def uml_assoc_vertical(d, whole, part, composition=False, mult_whole="1", mult_part="0..*"):
    a, b = side(whole, "bottom"), side(part, "top")
    d.line((a, b), fill=BLACK, width=4)
    txt(d, (a[0] + 14, a[1] + 17), mult_whole, 17)
    txt(d, (b[0] + 14, b[1] - 25), mult_part, 17)
    if composition:
        d.polygon([(a[0],a[1]),(a[0]-14,a[1]+20),(a[0],a[1]+40),(a[0]+14,a[1]+20)], fill=BLACK)


def crow_horizontal(d, parent, child, parent_side="right", child_side="left", parent_optional=False):
    a, b = side(parent, parent_side), side(child, child_side)
    mx = (a[0] + b[0]) // 2
    d.line((a, (mx, a[1]), (mx, b[1]), b), fill=BLACK, width=4, joint="curve")
    direction = 1 if b[0] > a[0] else -1
    # Parent: |o for [0..1] FK target, otherwise ||.
    d.line((a[0] + 13*direction, a[1]-15, a[0] + 13*direction, a[1]+15), fill=BLACK, width=4)
    if parent_optional:
        cx = a[0] + 34*direction
        d.ellipse((cx-10, a[1]-10, cx+10, a[1]+10), outline=BLACK, width=4)
    else:
        x2 = a[0] + 31*direction
        d.line((x2, a[1]-15, x2, a[1]+15), fill=BLACK, width=4)
    # Child: o< (zero or many), crow foot nearest child.
    cx = b[0] - 42*direction
    d.ellipse((cx-10, b[1]-10, cx+10, b[1]+10), outline=BLACK, width=4)
    stem = b[0] - 24*direction
    d.line((cx + 10*direction, b[1], stem, b[1]), fill=BLACK, width=4)
    d.line((stem, b[1], b[0], b[1]), fill=BLACK, width=4)
    d.line((stem, b[1], b[0], b[1]-20), fill=BLACK, width=4)
    d.line((stem, b[1], b[0], b[1]+20), fill=BLACK, width=4)


def crow_vertical_routed(d, parent, child, via=None, parent_optional=False):
    """Crow's Foot on a top(parent)-to-bottom(child) routed relationship."""
    a, b = side(parent, "bottom"), side(child, "top")
    pts = [a] + (via or []) + [b]
    d.line(pts, fill=BLACK, width=4, joint="curve")
    # Parent end, symbol nearest parent: |o when [0..1], || when mandatory.
    d.line((a[0]-15,a[1]+12,a[0]+15,a[1]+12),fill=BLACK,width=4)
    if parent_optional:
        d.ellipse((a[0]-10,a[1]+27,a[0]+10,a[1]+47),outline=BLACK,width=4)
    else:
        d.line((a[0]-15,a[1]+29,a[0]+15,a[1]+29),fill=BLACK,width=4)
    # Child end, symbol nearest child: crow foot preceded by optional circle.
    d.ellipse((b[0]-10,b[1]-61,b[0]+10,b[1]-41),outline=BLACK,width=4)
    d.line((b[0],b[1]-41,b[0],b[1]-24),fill=BLACK,width=4)
    d.line((b[0],b[1]-24,b[0],b[1]),fill=BLACK,width=4)
    d.line((b[0],b[1]-24,b[0]-20,b[1]),fill=BLACK,width=4)
    d.line((b[0],b[1]-24,b[0]+20,b[1]),fill=BLACK,width=4)


def save(img, stem):
    img.save(OUT / f"{stem}.png", dpi=(300, 300), optimize=True)
    img.save(OUT / f"{stem}.pdf", "PDF", resolution=300.0)


def portraitize(stem, panels, heading, subtitle, scale=1.0):
    """Reflow semantic diagram panels onto an A4-like portrait canvas."""
    source = Image.open(OUT / f"{stem}.png").convert("RGB")
    pw, ph = 4200, 5940
    canvas = Image.new("RGB", (pw, ph), WHITE)
    draw = ImageDraw.Draw(canvas)
    txt(draw, (pw // 2, 90), heading, 46, True, "mm")
    txt(draw, (pw // 2, 145), subtitle, 22, False, "mm")
    y = 230
    for crop in panels:
        panel = source.crop(crop)
        # Remove unused whitespace inside each semantic panel before stacking.
        mask = panel.convert("L").point(lambda value: 255 if value < 245 else 0)
        bounds = mask.getbbox()
        if bounds:
            left=max(0,bounds[0]-20); top=max(0,bounds[1]-20)
            right=min(panel.width,bounds[2]+20); bottom=min(panel.height,bounds[3]+20)
            panel=panel.crop((left,top,right,bottom))
        if scale != 1.0:
            panel = panel.resize(
                (int(panel.width * scale), int(panel.height * scale)),
                Image.Resampling.LANCZOS,
            )
        x = (pw - panel.width) // 2
        canvas.paste(panel, (x, y))
        y += panel.height + 55
    canvas.save(OUT / f"{stem}.png", dpi=(300, 300), optimize=True)
    canvas.save(OUT / f"{stem}.pdf", "PDF", resolution=300.0)


def draw_class_diagram():
    img = Image.new("RGB", (W, H), WHITE); d = ImageDraw.Draw(img)
    title(d, "CLASS DIAGRAM SISTEM INFORMASI MASJID", "UML 2.x — struktur kelas dan hubungan implementasi utama")
    b = {}
    b["Donation"] = uml_box(d, 180, 280, 850, "Donation", ["- id: bigint","- category: string","- amount: decimal","- source: string"], ["+ scopeIncome(query)"], "entity")
    b["Expense"] = uml_box(d, 180, 820, 850, "Expense", ["- id: bigint","- amount: decimal","- expenseDate: date","- scope: string"], ["+ scopeFinance(query, scope)"], "entity")
    b["FinanceSummary"] = uml_box(d, 1180, 300, 1050, "FinanceSummary", [], ["+ totalIncome(scope): float","+ totalExpenses(scope): float","+ balance(scope): float"], "service")
    b["FinanceExport"] = uml_box(d, 1180, 870, 1050, "FinanceMonthlyExport", [], ["+ monthlySummaryRows(...): array","+ streamDownloadFromFormState(...): Response"], "service")

    b["User"] = uml_box(d, 2500, 250, 820, "User", ["- id: bigint","- name: string","- email: string","- role: string"], ["+ canAccessPanel(): bool"], "entity")
    b["FcmToken"] = uml_box(d, 3600, 220, 900, "FcmToken", ["- id: bigint","- userId: bigint [0..1]","- tokenHash: string","- isActive: bool"], ["+ hashToken(token): string"], "entity")
    b["Push"] = uml_box(d, 3600, 800, 900, "PushNotification", ["- id: bigint","- createdByUserId: bigint [0..1]","- title: string","- status: string","- scheduledAt: datetime [0..1]"], [], "entity")
    b["Settings"] = uml_box(d, 2500, 850, 820, "NotificationSetting", ["- notificationsEnabled: bool","- pembangunanDay: int","- pembangunanTime: string","- routineReminderTime: string"], ["+ instance(): NotificationSetting"], "entity")

    b["Activities"] = uml_box(d, 180, 1660, 980, "ActivitiesPageContent", ["- routinePrograms: json","- holidayEvents: json"], ["+ routineProgramsWithPushReminder(): array"], "entity")
    b["Auto"] = uml_box(d, 1370, 1590, 1150, "AutomatedPushNotificationService", [], ["+ sendRoutineRemindersForToday(): int","+ sendWeeklyPembangunanIfDue(): bool","- queueAutomatedNotification(...): PushNotification"], "service")
    b["Job"] = uml_box(d, 2800, 1640, 850, "SendPushNotificationJob", ["- notificationId: int"], ["+ handle(service): void"], "queued job")
    b["FcmService"] = uml_box(d, 3900, 1630, 880, "FcmNotificationService", [], ["+ sendNotification(notification): array","- deactivateTokens(tokens): void"], "service")

    b["ActivitySection"] = uml_box(d, 180, 2500, 680, "HomeActivitySection", ["- id: bigint"], ["+ items(): HasMany"], "entity")
    b["ActivityItem"] = uml_box(d, 180, 2970, 680, "HomeActivityItem", ["- sectionId: bigint","- title: string [0..1]"], ["+ section(): BelongsTo"], "entity")
    b["SupportSection"] = uml_box(d, 1050, 2500, 680, "HomeSupportSection", ["- id: bigint"], ["+ cards(): HasMany"], "entity")
    b["SupportCard"] = uml_box(d, 1050, 2970, 680, "HomeSupportCard", ["- sectionId: bigint","- title: string [0..1]"], ["+ section(): BelongsTo"], "entity")
    b["EventSection"] = uml_box(d, 1920, 2500, 680, "HomeEventSection", ["- id: bigint"], ["+ events(): HasMany"], "entity")
    b["Upcoming"] = uml_box(d, 1920, 2970, 680, "HomeUpcomingEvent", ["- sectionId: bigint","- startsAt: datetime [0..1]"], ["+ section(): BelongsTo"], "entity")
    b["Profile"] = uml_box(d, 2950, 2520, 780, "ProfilePageContent", ["- historyTimeline: json","- missions: json","- structure: json"], ["+ instance(): ProfilePageContent"], "entity")
    b["DonationPage"] = uml_box(d, 3890, 2520, 850, "DonationPageContent", ["- categories: json","- paymentMethods: json"], ["+ instance(): DonationPageContent"], "entity")

    uml_dependency(d,b["FinanceSummary"],b["Donation"],"left","right",label="uses")
    uml_dependency(d,b["FinanceSummary"],b["Expense"],"left","right",label="uses")
    uml_dependency(d,b["FinanceExport"],b["Donation"],"left","right",label="uses")
    uml_dependency(d,b["FinanceExport"],b["Expense"],"left","right",label="uses")
    uml_assoc_vertical(d,b["User"],b["Settings"],False,"1","1")
    # Associations from User use plain solid lines and multiplicity.
    d.line((side(b["User"],"right"), side(b["FcmToken"],"left")), fill=BLACK, width=4)
    txt(d,(3340,390),"0..1",17); txt(d,(3530,390),"0..*",17)
    d.line((side(b["User"],"right"),(3430,520),(3430,980),side(b["Push"],"left")), fill=BLACK, width=4)
    txt(d,(3340,545),"0..1",17); txt(d,(3520,965),"0..*",17)
    uml_dependency(d,b["Auto"],b["Activities"],"left","right",label="reads")
    uml_dependency(d,b["Auto"],b["Settings"],"top","bottom",label="reads")
    uml_dependency(d,b["Auto"],b["Push"],"right","left",via=[(2650,1800),(2650,1100),(3600,1100)],label="creates")
    uml_dependency(d,b["Auto"],b["Job"],"right","left",label="dispatches")
    uml_dependency(d,b["Job"],b["FcmService"],"right","left",label="invokes")
    uml_dependency(d,b["FcmService"],b["FcmToken"],"top","bottom",label="reads")
    uml_assoc_vertical(d,b["ActivitySection"],b["ActivityItem"],True)
    uml_assoc_vertical(d,b["SupportSection"],b["SupportCard"],True)
    uml_assoc_vertical(d,b["EventSection"],b["Upcoming"],True)
    save(img,"class-diagram-masjid")


def draw_erd():
    img=Image.new("RGB",(W,H),WHITE); d=ImageDraw.Draw(img)
    title(d,"ENTITY RELATIONSHIP DIAGRAM", "Crow's Foot — tabel domain dan foreign key aktual PostgreSQL")
    b={}
    # Row 1: account and notification relationships.
    b["FCM"]=entity_box(d,180,260,1050,"fcm_tokens",[("PK","id","bigint"),("FK","user_id","bigint NULL"),("","token","text"),("UK","token_hash","varchar"),("","platform","varchar NULL"),("","is_active","boolean")])
    b["USER"]=entity_box(d,1900,280,1000,"users",[("PK","id","bigint"),("","name","varchar"),("UK","email","varchar"),("","password","varchar"),("","role","varchar")])
    b["PUSH"]=entity_box(d,3550,230,1200,"push_notifications",[("PK","id","bigint"),("FK","created_by_user_id","bigint NULL"),("","title","varchar"),("","body","text"),("","target_audience","varchar"),("","status","varchar"),("","scheduled_at","timestamp NULL"),("","sent_at","timestamp NULL")])
    crow_horizontal(d,b["USER"],b["FCM"],"left","right",True)
    crow_horizontal(d,b["USER"],b["PUSH"],"right","left",True)

    # Row 2: three actual one-to-many content relations.
    b["AS"]=entity_box(d,180,1080700,"home_activity_sections",[("PK","id","bigint"),("","kicker","varchar NULL"),("","heading","varchar NULL")])
    b["AI"]=entity_box(d,1350,1010,1080,"home_activity_items",[("PK","id","bigint"),("FK","home_activity_section_id","bigint"),("","sort_order","smallint"),("","title","varchar NULL"),("","image","varchar NULL")])
    b["SS"]=entity_box(d,2750,1080700,"home_support_sections",[("PK","id","bigint"),("","heading","varchar NULL"),("","side_image","varchar NULL")])
    b["SC"]=entity_box(d,3900,990,900,"home_support_cards",[("PK","id","bigint"),("FK","home_support_section_id","bigint"),("","sort_order","smallint"),("","title","varchar NULL"),("","cta_link","varchar NULL")])
    crow_horizontal(d,b["AS"],b["AI"],"right","left",False)
    crow_horizontal(d,b["SS"],b["SC"],"right","left",False)

    # Row 3: event relation and finance tables.
    b["ES"]=entity_box(d,180,1840700,"home_event_sections",[("PK","id","bigint"),("","heading","varchar NULL"),("","side_image","varchar NULL")])
    b["UE"]=entity_box(d,1350,1770,1080,"home_upcoming_events",[("PK","id","bigint"),("FK","home_event_section_id","bigint"),("","sort_order","smallint"),("","title","varchar NULL"),("","starts_at","timestamp NULL")])
    b["DON"]=entity_box(d,2750,1720,930,"donations",[("PK","id","bigint"),("","full_name","varchar"),("","category","varchar"),("","payment_method","varchar"),("","amount","decimal"),("","source","varchar")])
    b["EXP"]=entity_box(d,3900,1770,900,"expenses",[("PK","id","bigint"),("","title","varchar"),("","amount","decimal"),("","expense_date","date"),("","scope","varchar")])
    crow_horizontal(d,b["ES"],b["UE"],"right","left",False)

    # Row 4: singleton CMS and interaction tables; intentionally no invented FK lines.
    b["ACT"]=entity_box(d,180,2580,940,"activities_page_contents",[("PK","id","bigint"),("","page_title","varchar NULL"),("","routine_programs","json NULL"),("","holiday_events","json NULL")])
    b["PROF"]=entity_box(d,1250,2540,900,"profile_page_contents",[("PK","id","bigint"),("","mosque_name","varchar NULL"),("","history_timeline","json NULL"),("","missions","json NULL"),("","structure","json NULL")])
    b["DP"]=entity_box(d,2280,2580,900,"donation_page_contents",[("PK","id","bigint"),("","page_title","varchar NULL"),("","categories","json NULL"),("","payment_methods","json NULL")])
    b["SET"]=entity_box(d,3310,2510,900,"notification_settings",[("PK","id","bigint"),("","notifications_enabled","boolean"),("","pembangunan_day","smallint"),("","pembangunan_time","varchar"),("","routine_time","varchar")])
    b["CONTACT"]=entity_box(d,4340,2580,500,"contact_messages",[("PK","id","bigint"),("","name","varchar"),("","email","varchar"),("","message","text")])
    txt(d,(W//2,3400),"Catatan: tabel tanpa garis memang tidak memiliki foreign key pada skema aktual; relasi tidak dibuat secara asumtif.",20,False,"ma")
    save(img,"erd-masjid")


def draw_complete_class_diagram():
    img=Image.new("RGB",(W,H),WHITE); d=ImageDraw.Draw(img)
    title(d,"CLASS DIAGRAM SISTEM INFORMASI MASJID JAMI AR-RAHMAH","23 kelas domain/model aktual — UML 2.x")
    b={}
    # Transaction and finance domain models.
    b["Donation"]=uml_box(d,1150,340,600,"Donation",["- id: bigint","- fullName: string","- phone: string [0..1]","- category: string","- paymentMethod: string","- amount: decimal","- source: string"],["+ scopeIncome(query)"],"entity")
    b["Expense"]=uml_box(d,1600,340,600,"Expense",["- id: bigint","- title: string","- amount: decimal","- expenseDate: date","- notes: text [0..1]","- scope: string"],["+ scopeFinance(query, scope)"],"entity")
    b["Contact"]=uml_box(d,1600,820,620,"ContactMessage",["- id: bigint","- name: string","- email: string","- message: text"],[],"entity")
    # Main CMS singleton models.
    b["Site"]=uml_box(d,2050,340,590,"SiteSettings",["- id: bigint","- brandPrimary: string [0..1]","- logoPath: string [0..1]","- phone: string [0..1]","- email: string [0..1]","- mainNavigation: json [0..1]","- prayerLatitude: decimal [0..1]","- prayerLongitude: decimal [0..1]"],["+ instance(): SiteSettings"],"singleton")
    b["Activities"]=uml_box(d,2500,340,590,"ActivitiesPageContent",["- id: bigint","- pageTitle: string [0..1]","- routineDescription: text [0..1]","- routinePrograms: json [0..1]","- holidayEvents: json [0..1]"],["+ instance(): ActivitiesPageContent","+ findItem(type,id): array [0..1]"],"singleton")
    b["Profile"]=uml_box(d,2950,340,590,"ProfilePageContent",["- id: bigint","- mosqueName: string [0..1]","- history: text [0..1]","- historyTimeline: json [0..1]","- vision: text [0..1]","- missions: json [0..1]","- structure: json [0..1]"],["+ instance(): ProfilePageContent"],"singleton")
    b["DonationPage"]=uml_box(d,3400,340,620,"DonationPageContent",["- id: bigint","- pageTitle: string [0..1]","- introTitle: string [0..1]","- categories: json [0..1]","- paymentMethods: json [0..1]"],["+ instance(): DonationPageContent"],"singleton")
    # Authentication and notification models.
    b["Settings"]=uml_box(d,3850,340,620,"NotificationSetting",["- id: bigint","- notificationsEnabled: bool","- pembangunanEnabled: bool","- pembangunanDay: int","- pembangunanTime: string","- routineEnabled: bool","- routineTime: string"],["+ instance(): NotificationSetting"],"singleton")
    b["User"]=uml_box(d,4300,340,620,"User",["- id: bigint","- name: string","- email: string","- password: string","- role: string"],["+ canAccessPanel(): bool","+ fcmTokens(): HasMany"],"entity")
    b["Fcm"]=uml_box(d,3700,820,650,"FcmToken",["- id: bigint","- userId: bigint [0..1]","- token: text","- tokenHash: string","- platform: string [0..1]","- isActive: bool"],["+ user(): BelongsTo","+ hashToken(token): string"],"entity")
    b["Push"]=uml_box(d,4300,790,680,"PushNotification",["- id: bigint","- createdByUserId: bigint [0..1]","- title: string","- body: text","- status: string","- scheduledAt: datetime [0..1]","- sentAt: datetime [0..1]"],["+ createdBy(): BelongsTo"],"entity")
    user_bottom=side(b["User"],"bottom")
    for child in (b["Fcm"],b["Push"]):
        child_top=side(child,"top")
        route_y=(user_bottom[1]+child_top[1])//2
        d.line((user_bottom,(user_bottom[0],route_y),(child_top[0],route_y),child_top),fill=BLACK,width=4)
        txt(d,(user_bottom[0]+12,user_bottom[1]+20),"1",17)
        txt(d,(child_top[0]+12,child_top[1]-22),"0..*",17)
    # Home singleton models.
    singleton_specs=[
      ("Hero",1150,1300,"HomeHero",["- heroKicker: string [0..1]","- heroSubtitle: text [0..1]","- heroImage: string [0..1]","- verseTranslation: text [0..1]","- verseReference: string [0..1]","- ctaRoute: string [0..1]"],"HomeHero"),
      ("About",1750,1300,"HomeAbout",["- kicker: string [0..1]","- title: string [0..1]","- body: text [0..1]","- aboutImages: json [0..1]","- ctaPrimaryRoute: string [0..1]"],"HomeAbout"),
      ("Roster",2350,1300,"HomeOfficerRoster",["- sectionKicker: string [0..1]","- sectionTitle: string [0..1]","- officers: json [0..1]"],"HomeOfficerRoster"),
      ("Construction",1150,2050,"HomeConstructionHighlight",["- kicker: string [0..1]","- heading: string [0..1]","- totalCaption: text [0..1]","- goalAmount: bigint","- ctaLabel: string [0..1]"],"HomeConstructionHighlight"),
      ("Pitch",1750,2050,"HomeDonationPitch",["- kicker: string [0..1]","- title: string [0..1]","- body: text [0..1]","- ctaPrimaryRoute: string [0..1]"],"HomeDonationPitch"),
      ("Media",2350,2050,"HomePageMedia",["- videoSectionTitle: string [0..1]","- videoUrl: string [0..1]","- videoFile: string [0..1]","- videoEmbedHtml: text [0..1]","- mapEmbedUrl: string [0..1]"],"HomePageMedia"),
    ]
    for key,x,y,name,attrs,ret in singleton_specs:
        b[key]=uml_box(d,x,y,900,name,attrs,[f"+ instance(): {ret}"],"singleton")
    # Relational home models with compositions.
    pairs=[
      ("ActivitySection","ActivityItem",3000,"HomeActivitySection",["- id: bigint","- kicker: string [0..1]","- heading: string [0..1]"],["+ items(): HasMany"],"HomeActivityItem",["- id: bigint","- sectionId: bigint","- sortOrder: int","- title: string [0..1]","- image: string [0..1]"],["+ section(): BelongsTo"]),
      ("SupportSection","SupportCard",3800,"HomeSupportSection",["- id: bigint","- kicker: string [0..1]","- heading: string [0..1]","- sideImage: string [0..1]"],["+ cards(): HasMany"],"HomeSupportCard",["- id: bigint","- sectionId: bigint","- sortOrder: int","- title: string [0..1]","- ctaLink: string [0..1]"],["+ section(): BelongsTo"]),
      ("EventSection","Upcoming",4600,"HomeEventSection",["- id: bigint","- kicker: string [0..1]","- heading: string [0..1]","- sideImage: string [0..1]"],["+ events(): HasMany"],"HomeUpcomingEvent",["- id: bigint","- sectionId: bigint","- sortOrder: int","- title: string [0..1]","- startsAt: datetime [0..1]"],["+ section(): BelongsTo"]),
    ]
    for pk,ck,x,pn,pa,pm,cn,ca,cm in pairs:
        # Keep each parent/child pair aligned, but fit the boxes to their content.
        pair_w=max(
            natural_uml_width(d,pn,pa,pm,"singleton"),
            natural_uml_width(d,cn,ca,cm,"entity"),
        )
        fitted_x=int(x+(1000-pair_w)/2)
        # A negative width preserves this shared measured width so both ends
        # remain perfectly aligned while all other classes fit independently.
        b[pk]=uml_box(d,fitted_x,1300,-pair_w,pn,pa,pm,"singleton")
        b[ck]=uml_box(d,fitted_x,2050,-pair_w,cn,ca,cm,"entity")
        uml_assoc_vertical(d,b[pk],b[ck],True,"1","0..*")
    save(img,"class-diagram-masjid")


def draw_complete_erd():
    img=Image.new("RGB",(W,H),WHITE); d=ImageDraw.Draw(img)
    title(d,"ENTITY RELATIONSHIP DIAGRAM SISTEM INFORMASI MASJID","23 tabel domain — Crow's Foot berdasarkan foreign key aktual PostgreSQL")
    b={}
    b["Donation"]=entity_box(d,130,340,600,"donations",[("PK","id","bigint"),("","full_name","varchar"),("","phone","varchar NULL"),("","address","varchar NULL"),("","category","varchar"),("","payment_method","varchar"),("","receipt_path","varchar NULL"),("","amount","decimal"),("","source","varchar")])
    b["Expense"]=entity_box(d,780,340,600,"expenses",[("PK","id","bigint"),("","title","varchar"),("","amount","decimal"),("","expense_date","date"),("","notes","text NULL"),("","scope","varchar")])
    b["Contact"]=entity_box(d,450,1060,620,"contact_messages",[("PK","id","bigint"),("","name","varchar"),("","email","varchar"),("","message","text")])
    b["Site"]=entity_box(d,1560,330,590,"site_settings",[("PK","id","bigint"),("","brand_primary","varchar NULL"),("","brand_secondary","varchar NULL"),("","logo_path","varchar NULL"),("","phone","varchar NULL"),("","email","varchar NULL"),("","address_full","text NULL"),("","main_navigation","json NULL"),("","prayer_latitude","decimal NULL"),("","prayer_longitude","decimal NULL")])
    b["Activities"]=entity_box(d,700,340,590,"activities_page_contents",[("PK","id","bigint"),("","page_title","varchar NULL"),("","routine_description","text NULL"),("","routine_programs","json NULL"),("","holiday_events","json NULL")])
    b["Profile"]=entity_box(d,2840,330,590,"profile_page_contents",[("PK","id","bigint"),("","mosque_name","varchar NULL"),("","history","text NULL"),("","history_timeline","json NULL"),("","vision","text NULL"),("","missions","json NULL"),("","structure","json NULL")])
    b["DonationPage"]=entity_box(d,3480,340,620,"donation_page_contents",[("PK","id","bigint"),("","page_title","varchar NULL"),("","intro_title","varchar NULL"),("","categories","json NULL"),("","payment_methods","json NULL")])
    b["Settings"]=entity_box(d,4290,340,620,"notification_settings",[("PK","id","bigint"),("","notifications_enabled","boolean"),("","pembangunan_enabled","boolean"),("","pembangunan_day","smallint"),("","pembangunan_time","varchar"),("","routine_enabled","boolean"),("","routine_time","varchar")])
    b["User"]=entity_box(d,5010,340,620,"users",[("PK","id","bigint"),("","name","varchar"),("UK","email","varchar"),("","password","varchar"),("","role","varchar")])
    b["Fcm"]=entity_box(d,4450,1050,650,"fcm_tokens",[("PK","id","bigint"),("FK","user_id","bigint NULL"),("","token","text"),("UK","token_hash","varchar"),("","platform","varchar NULL"),("","is_active","boolean")])
    b["Push"]=entity_box(d,5650,1010,680,"push_notifications",[("PK","id","bigint"),("FK","created_by_user_id","bigint NULL"),("","title","varchar"),("","body","text"),("","target_audience","varchar"),("","status","varchar"),("","scheduled_at","timestamp NULL"),("","sent_at","timestamp NULL")])
    # Nullable user foreign keys: each token/notification has 0..1 user,
    # while one user can own/create 0..* records.
    crow_vertical_routed(d,b["User"],b["Fcm"],[(5320,940),(4775,940)],True)
    crow_vertical_routed(d,b["User"],b["Push"],[(5320,950),(5990,950)],True)
    # Home singleton tables.
    singles=[
      (130,2020,"home_heroes",[("PK","id","bigint"),("","hero_kicker","varchar NULL"),("","hero_subtitle","text NULL"),("","hero_image","varchar NULL"),("","hero_verse_ref","varchar NULL"),("","hero_cta_route","varchar NULL")]),
      (1130,2020,"home_abouts",[("PK","id","bigint"),("","kicker","varchar NULL"),("","title","varchar NULL"),("","body","text NULL"),("","about_images","json NULL"),("","cta_primary_route","varchar NULL")]),
      (2130,2020,"home_officer_rosters",[("PK","id","bigint"),("","section_kicker","varchar NULL"),("","section_title","varchar NULL"),("","officers","json NULL")]),
      (130,3030,"home_construction_highlights",[("PK","id","bigint"),("","kicker","varchar NULL"),("","heading","varchar NULL"),("","total_caption","text NULL"),("","goal_amount","bigint"),("","cta_label","varchar NULL")]),
      (1130,3030,"home_donation_pitches",[("PK","id","bigint"),("","kicker","varchar NULL"),("","title","varchar NULL"),("","body","text NULL"),("","cta_primary_route","varchar NULL")]),
      (2130,3030,"home_page_media",[("PK","id","bigint"),("","video_section_title","varchar NULL"),("","video_url","varchar NULL"),("","video_file","varchar NULL"),("","video_embed_html","text NULL"),("","map_embed_url","varchar NULL")]),
    ]
    for x,y,n,rows in singles: entity_box(d,x,y,900,n,rows)
    pairs=[
      ("AS","AI",3500,"home_activity_sections",[("PK","id","bigint"),("","kicker","varchar NULL"),("","heading","varchar NULL")],"home_activity_items",[("PK","id","bigint"),("FK","home_activity_section_id","bigint"),("","sort_order","smallint"),("","title","varchar NULL"),("","image","varchar NULL")]),
      ("SS","SC",4635,"home_support_sections",[("PK","id","bigint"),("","kicker","varchar NULL"),("","heading","varchar NULL"),("","side_image","varchar NULL")],"home_support_cards",[("PK","id","bigint"),("FK","home_support_section_id","bigint"),("","sort_order","smallint"),("","title","varchar NULL"),("","cta_link","varchar NULL")]),
      ("ES","UE",5770,"home_event_sections",[("PK","id","bigint"),("","kicker","varchar NULL"),("","heading","varchar NULL"),("","side_image","varchar NULL")],"home_upcoming_events",[("PK","id","bigint"),("FK","home_event_section_id","bigint"),("","sort_order","smallint"),("","title","varchar NULL"),("","starts_at","timestamp NULL")]),
    ]
    for pk,ck,x,pn,pr,cn,cr in pairs:
        b[pk]=entity_box(d,x,2090,1000,pn,pr); b[ck]=entity_box(d,x,3150,1000,cn,cr)
        # Each child requires exactly one parent; parent may contain zero or many children.
        crow_vertical_routed(d,b[pk],b[ck],parent_optional=False)
    txt(d,(W//2,3600),"created_at dan updated_at diringkas; hanya lima foreign key aktual yang membentuk garis relasi.",20,False,"ma")
    save(img,"erd-masjid")


def draw_packed_erd():
    img=Image.new("RGB",(W,H),WHITE); d=ImageDraw.Draw(img)
    title(d,"ENTITY RELATIONSHIP DIAGRAM SISTEM INFORMASI MASJID","23 tabel domain — ukuran tabel disesuaikan otomatis dengan isi")
    b={}
    b.update(place_entity_row(d,220,[
      ("Donation","donations",[("PK","id","bigint"),("","full_name","varchar"),("","phone","varchar NULL"),("","address","varchar NULL"),("","category","varchar"),("","payment_method","varchar"),("","receipt_path","varchar NULL"),("","amount","decimal"),("","source","varchar")]),
      ("Expense","expenses",[("PK","id","bigint"),("","title","varchar"),("","amount","decimal"),("","expense_date","date"),("","notes","text NULL"),("","scope","varchar")]),
      ("Site","site_settings",[("PK","id","bigint"),("","brand_primary","varchar NULL"),("","brand_secondary","varchar NULL"),("","logo_path","varchar NULL"),("","phone","varchar NULL"),("","email","varchar NULL"),("","address_full","text NULL"),("","main_navigation","json NULL"),("","prayer_latitude","decimal NULL"),("","prayer_longitude","decimal NULL")]),
      ("Activities","activities_page_contents",[("PK","id","bigint"),("","page_title","varchar NULL"),("","routine_description","text NULL"),("","routine_programs","json NULL"),("","holiday_events","json NULL")]),
      ("Profile","profile_page_contents",[("PK","id","bigint"),("","mosque_name","varchar NULL"),("","history","text NULL"),("","history_timeline","json NULL"),("","vision","text NULL"),("","missions","json NULL"),("","structure","json NULL")]),
      ("DonationPage","donation_page_contents",[("PK","id","bigint"),("","page_title","varchar NULL"),("","intro_title","varchar NULL"),("","categories","json NULL"),("","payment_methods","json NULL")]),
      ("Settings","notification_settings",[("PK","id","bigint"),("","notifications_enabled","boolean"),("","pembangunan_enabled","boolean"),("","pembangunan_day","smallint"),("","pembangunan_time","varchar"),("","routine_enabled","boolean"),("","routine_time","varchar")]),
    ],55))
    b.update(place_entity_row(d,700,[
      ("Contact","contact_messages",[("PK","id","bigint"),("","name","varchar"),("","email","varchar"),("","message","text")]),
      ("User","users",[("PK","id","bigint"),("","name","varchar"),("UK","email","varchar"),("","password","varchar"),("","role","varchar")]),
      ("Fcm","fcm_tokens",[("PK","id","bigint"),("FK","user_id","bigint NULL"),("","token","text"),("UK","token_hash","varchar"),("","platform","varchar NULL"),("","is_active","boolean")]),
      ("Push","push_notifications",[("PK","id","bigint"),("FK","created_by_user_id","bigint NULL"),("","title","varchar"),("","body","text"),("","target_audience","varchar"),("","status","varchar"),("","scheduled_at","timestamp NULL"),("","sent_at","timestamp NULL")]),
    ],120))
    crow_horizontal(d,b["User"],b["Fcm"],"right","left",True)
    # Second user relationship routed below the row to avoid crossing FCM_TOKENS.
    a,bp=side(b["User"],"bottom"),side(b["Push"],"bottom")
    route_y=max(b["User"][3],b["Push"][3])+90
    d.line((a,(a[0],route_y),(bp[0],route_y),bp),fill=BLACK,width=4)
    txt(d,(a[0]+15,a[1]+22),"0..1",17); txt(d,(bp[0]+15,bp[1]+22),"0..*",17)
    b.update(place_entity_row(d,1220,[
      ("Hero","home_heroes",[("PK","id","bigint"),("","hero_kicker","varchar NULL"),("","hero_subtitle","text NULL"),("","hero_image","varchar NULL"),("","hero_verse_ref","varchar NULL"),("","hero_cta_route","varchar NULL")]),
      ("About","home_abouts",[("PK","id","bigint"),("","kicker","varchar NULL"),("","title","varchar NULL"),("","body","text NULL"),("","about_images","json NULL"),("","cta_primary_route","varchar NULL")]),
      ("Roster","home_officer_rosters",[("PK","id","bigint"),("","section_kicker","varchar NULL"),("","section_title","varchar NULL"),("","officers","json NULL")]),
      ("Construction","home_construction_highlights",[("PK","id","bigint"),("","kicker","varchar NULL"),("","heading","varchar NULL"),("","total_caption","text NULL"),("","goal_amount","bigint"),("","cta_label","varchar NULL")]),
      ("Pitch","home_donation_pitches",[("PK","id","bigint"),("","kicker","varchar NULL"),("","title","varchar NULL"),("","body","text NULL"),("","cta_primary_route","varchar NULL")]),
      ("Media","home_page_media",[("PK","id","bigint"),("","video_section_title","varchar NULL"),("","video_url","varchar NULL"),("","video_file","varchar NULL"),("","video_embed_html","text NULL"),("","map_embed_url","varchar NULL")]),
    ],75))
    b.update(place_entity_row(d,1800,[
      ("AS","home_activity_sections",[("PK","id","bigint"),("","kicker","varchar NULL"),("","heading","varchar NULL")]),
      ("SS","home_support_sections",[("PK","id","bigint"),("","kicker","varchar NULL"),("","heading","varchar NULL"),("","side_image","varchar NULL")]),
      ("ES","home_event_sections",[("PK","id","bigint"),("","kicker","varchar NULL"),("","heading","varchar NULL"),("","side_image","varchar NULL")]),
    ],420))
    b.update(place_entity_row(d,2350,[
      ("AI","home_activity_items",[("PK","id","bigint"),("FK","home_activity_section_id","bigint"),("","sort_order","smallint"),("","title","varchar NULL"),("","image","varchar NULL")]),
      ("SC","home_support_cards",[("PK","id","bigint"),("FK","home_support_section_id","bigint"),("","sort_order","smallint"),("","title","varchar NULL"),("","cta_link","varchar NULL")]),
      ("UE","home_upcoming_events",[("PK","id","bigint"),("FK","home_event_section_id","bigint"),("","sort_order","smallint"),("","title","varchar NULL"),("","starts_at","timestamp NULL")]),
    ],320))
    crow_vertical_routed(d,b["AS"],b["AI"])
    crow_vertical_routed(d,b["SS"],b["SC"])
    crow_vertical_routed(d,b["ES"],b["UE"])
    txt(d,(W//2,2840),"Petugas harian tersimpan pada HOME_OFFICER_ROSTERS.officers (JSON). created_at dan updated_at diringkas.",20,False,"ma")
    save(img,"erd-masjid")


if __name__ == "__main__":
    draw_complete_class_diagram(); draw_packed_erd()
    portraitize(
        "class-diagram-masjid",
        [
            (1100,180,2940,1300),
            (2900,180,4750,1300),
            (1100,1300,2800,2700),
            (3200,1300,5350,2700),
        ],
        "CLASS DIAGRAM SISTEM INFORMASI MASJID JAMI AR-RAHMAH",
        "23 kelas domain/model aktual — UML 2.x — format potret",
        scale=1.1,
    )
    portraitize(
        "erd-masjid",
        [
            (1830,170,3690,680),
            (3710,170,5160,680),
            (2450,680,4550,1160),
            (2000,1180,3440,1750),
            (3440,1180,5000,1750),
            (2400,1700,4600,2700),
        ],
        "ENTITY RELATIONSHIP DIAGRAM SISTEM INFORMASI MASJID",
        "23 tabel domain — Crow's Foot — format potret",
        scale=1.3,
    )
    print("Complete 23-model portrait diagrams generated")
