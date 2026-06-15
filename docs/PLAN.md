# KE HOACH XUAT BAN TAI LIEU TECHSHOP

## TONG QUAN

**Tai lieu hien tai:** HUONG_DAN_LAB.md (1852 dong)
**Noi dung:** 6 bai lab day du ve xay dung e-commerce voi PHP MVC

## MUC TIEU

1. Chuyen doi sang LaTeX de xuat ban giao trinh chuyen nghiep
2. Tao slides PowerPoint/Beamer cho tung bai giang
3. Bo sung hinh anh, so do minh hoa
4. Tao ban PDF chat luong cao

---

## PHASE 1: CHUYEN DOI SANG LATEX

### 1.1. Thiet lap cau truc LaTeX

**Thu muc:** `docs/latex/`

**Cau truc file:**
```
latex/
├── main.tex              # File chinh
├── preamble.tex          # Cau hinh, package
├── chapters/
│   ├── chapter1.tex     # Bai 1: MVC Pattern
│   ├── chapter2.tex     # Bai 2: CRUD Category
│   ├── chapter3.tex     # Bai 3: Product Upload
│   ├── chapter4.tex     # Bai 4: Authentication
│   ├── chapter5.tex     # Bai 5: Shopping Cart
│   └── chapter6.tex     # Bai 6: RESTful API
├── images/              # Hinh anh, so do
└── code/                # Code snippets
```

**Packages can dung:**
- `listings` - Syntax highlighting cho code
- `graphicx` - Chen hinh anh
- `hyperref` - Tao link noi bo
- `tcolorbox` - Box dep cho code va chu thich
- `fancyhdr` - Header/footer
- `geometry` - Dinh dang trang

### 1.2. Chuyen doi noi dung

**Buoc 1:** Tao file main.tex va preamble.tex
**Buoc 2:** Tach 6 bai thanh 6 chapter rieng biet
**Buoc 3:** Format code voi listings package
**Buoc 4:** Them hinh anh minh hoa (database schema, flow chart, screenshots)
**Buoc 5:** Tao muc luc tu dong
**Buoc 6:** Build PDF

**Thoi gian uoc tinh:** 2-3 gio

---

## PHASE 2: TAO SLIDES

### 2.1. Lua chon cong cu

**Tuy chon A: Beamer (LaTeX)**
- Uu diem: Chuyen nghiep, syntax highlighting tot, tich hop voi LaTeX
- Nhuoc diem: Kho chinh sua neu khong quen LaTeX

**Tuy chon B: PowerPoint/Google Slides**
- Uu diem: De su dung, nhieu mau co san
- Nhuoc diem: Code formatting khong dep bang Beamer

**Khuyen nghi:** Beamer

### 2.2. Cau truc slides cho moi bai

**Template chuan cho moi bai:**

1. **Slide 1:** Tieu de bai + Muc tieu hoc tap
2. **Slide 2-3:** Ly thuyet co ban
3. **Slide 4-8:** Thuc hanh tung buoc (voi code)
4. **Slide 9:** Demo/Screenshots
5. **Slide 10:** Kiem tra + Bai tap
6. **Slide 11:** Tom tat + Q&A

**So luong slides uoc tinh:**
- Bai 1: ~15 slides
- Bai 2: ~20 slides
- Bai 3: ~20 slides
- Bai 4: ~25 slides
- Bai 5: ~25 slides
- Bai 6: ~30 slides
- **Tong:** ~135 slides

### 2.3. Noi dung tren slides

**Nguyen tac:**
- Code phai de doc (font lon, syntax highlight)
- Moi slide 1 y chinh
- Them hinh anh minh hoa
- Chu khong qua nhieu
- Dung bullet points

**Thoi gian uoc tinh:** 4-5 gio

---

## PHASE 3: BO SUNG HINH ANH

### 3.1. Loai hinh anh can tao

**Database Schema:**
- [ ] So do quan he giua cac bang (ERD)
- [ ] Foreign key relationships

**Architecture Diagrams:**
- [ ] MVC flow diagram
- [ ] Request lifecycle
- [ ] Session vs JWT comparison

**Screenshots:**
- [ ] Giao dien web (trang chu, product list, cart, checkout)
- [ ] phpMyAdmin (database)
- [ ] API testing (Postman/curl)

**Flowcharts:**
- [ ] Login flow
- [ ] Checkout process
- [ ] API authentication flow

### 3.2. Cong cu tao hinh

- **Draw.io / diagrams.net** - Free, cho so do
- **dbdiagram.io** - Database ERD
- **Carbon** - Code screenshots dep
- **Snipping Tool** - Chup man hinh

**Thoi gian uoc tinh:** 2-3 gio

---

## PHASE 4: XUAT BAN

### 4.1. LaTeX PDF

**Build:**
```bash
cd docs/latex
pdflatex main.tex
pdflatex main.tex  # Chay 2 lan de update muc luc
```

**Output:** `main.pdf` - Giao trinh day du

### 4.2. Slides PDF

**Build:**
```bash
cd docs/slides
pdflatex slides-bai1.tex
pdflatex slides-bai2.tex
...
```

**Output:** 6 file PDF cho 6 bai

### 4.3. Phan phoi

- Upload len Google Drive / Dropbox
- Chia se link cho sinh vien
- In thanh sach neu can

---

## TIMELINE TONG THE

| Phase | Task | Thoi gian | Uu tien |
|-------|------|-----------|---------|
| 1 | Thiet lap cau truc LaTeX | 30 phut | Cao |
| 1 | Chuyen doi noi dung sang LaTeX | 2-3 gio | Cao |
| 3 | Tao hinh anh minh hoa | 2-3 gio | Trung binh |
| 1 | Build LaTeX PDF | 15 phut | Cao |
| 2 | Tao Beamer slides cho 6 bai | 4-5 gio | Cao |
| 2 | Build slides PDF | 30 phut | Cao |
| 4 | Kiem tra va chinh sua | 1 gio | Thap |

**TONG THOI GIAN:** 10-13 gio

---

## BAT DAU TU DAU?

### Option A: Uu tien LaTeX (Giao trinh)
1. Tao main.tex + preamble.tex
2. Tach thanh 6 chapter
3. Build PDF co ban truoc
4. Them hinh anh sau

### Option B: Uu tien Slides
1. Tao slides cho Bai 1 truoc
2. Test format, mau
3. Nhan ban cho 5 bai con lai
4. Tao giao trinh sau

### Option C: Lam song song
1. Tao LaTeX structure + Chapter 1
2. Tao Slides Bai 1
3. Lap lai cho 5 bai con lai

**KHUYEN NGHI:** Option A - Uu tien giao trinh LaTeX vi:
- Co the dung lai de tham khao lau dai
- Sinh vien co tai lieu day du de tu hoc
- Slides co the tao nhanh sau khi co giao trinh

---

## YEU CAU TU BAN

Ban muon:
1. Bat dau voi LaTeX hay Slides?
2. Dung Beamer hay PowerPoint?
3. Toi lam het hay ban tu lam mot phan?
4. Can them gi khong? (Video tutorials, quiz, exercises rieng...)?
