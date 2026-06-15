# Makefile for LaTeX document

# Main file
MAIN = main
TEX = pdflatex
BIBTEX = bibtex

# Build PDF
all: $(MAIN).pdf

$(MAIN).pdf: $(MAIN).tex chapters/*.tex
	$(TEX) $(MAIN).tex
	$(TEX) $(MAIN).tex

# Clean auxiliary files
clean:
	rm -f *.aux *.log *.out *.toc *.lof *.lot *.fls *.fdb_latexmk *.synctex.gz

# Clean all including PDF
cleanall: clean
	rm -f $(MAIN).pdf

# Quick build (only once)
quick:
	$(TEX) $(MAIN).tex

.PHONY: all clean cleanall quick
