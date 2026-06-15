# Makefile for Beamer Slides

MAIN = slides
TEX = pdflatex

all: $(MAIN).pdf

$(MAIN).pdf: $(MAIN).tex sections/*.tex
	$(TEX) -interaction=nonstopmode $(MAIN).tex
	$(TEX) -interaction=nonstopmode $(MAIN).tex

clean:
	rm -f *.aux *.log *.out *.toc *.nav *.snm *.vrb

cleanall: clean
	rm -f $(MAIN).pdf

quick:
	$(TEX) -interaction=nonstopmode $(MAIN).tex

.PHONY: all clean cleanall quick
