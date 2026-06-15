# LaTeX Document - TechShop Lab Guide

## Requirements

- TeX Live / MiKTeX
- pdflatex

### Ubuntu/Debian
```bash
sudo apt-get install texlive-full texlive-lang-other
```

### macOS
```bash
brew install mactex
```

## Build PDF

### Using Make
```bash
cd docs/latex
make
```

### Manual build
```bash
pdflatex main.tex
pdflatex main.tex
```

### Clean
```bash
make clean
```

## Output

`main.pdf` - Complete lab guide
