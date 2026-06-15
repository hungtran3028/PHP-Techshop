# Beamer Slides - TechShop Lab

## Build slides PDF

```bash
cd docs/slides
make
```

## Output

`slides.pdf` - Complete presentation (all 6 labs)

## Structure

```
slides/
├── slides.tex        # Main presentation file
├── sections/         # 6 section files
│   ├── section1.tex  # Bai 1: MVC
│   ├── section2.tex  # Bai 2: CRUD
│   ├── section3.tex  # Bai 3: Upload
│   ├── section4.tex  # Bai 4: Auth
│   ├── section5.tex  # Bai 5: Cart
│   └── section6.tex  # Bai 6: API
├── Makefile
└── README.md
```

## Clean

```bash
make clean      # Remove aux files
make cleanall   # Remove PDF too
```
