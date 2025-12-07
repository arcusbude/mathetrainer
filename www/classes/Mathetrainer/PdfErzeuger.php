<?php

namespace Mathetrainer;

use TCPDF;

class PdfErzeuger
{
	/**
	 * @param Aufgabe[] $aufgaben
	 */
	public function erzeugePdf(array $aufgaben, string $datei = "uebungsblatt.pdf"): void
	{
		// Neues PDF erzeugen
		$pdf = new TCPDF();
		$pdf->SetCreator('Mathetrainer');
		$pdf->SetAuthor('Mathetrainer');
		$pdf->SetTitle('Mathe-Arbeitsblatt');

		// Keine Kopf- und Fußzeile
		$pdf->setPrintHeader(false);
		$pdf->setPrintFooter(false);

		$pdf->AddPage();


		// Überschrift
		$pdf->SetFont('helvetica', 'B', 18);
		$pdf->SetXY(20, 12);
		$pdf->Write(0, "Übung zu Addition und Subtraktion");

// Name + Datum
		$pdf->SetFont('helvetica', '', 14);
		$pdf->SetXY(20, 25);
		$pdf->Write(0, "Name: _____________________      Datum: _______");

// Abstand vor den Aufgaben
		$pdf->SetXY(20, 40);
		$pdf->SetFont('helvetica', 'B', 14);
		$pdf->Write(0, "Rechne aus:");
		$pdf->SetFont('helvetica', '', 14);

		$spalten = 3;
		$proSpalte = intdiv(count($aufgaben), $spalten);

		$columnWidth = 60;
		$xStart = 25;
		$yStart = 50;
		$zeilenHoehe = 10;

		$zahlBreite = 7;       // Breite für rechtsbündige Zahlen
		$operatorBreite = 10;   // Breite für + oder -
		$ergebnisBreite = 20;   // Breite für das = ___


// Jede der 3 großen Spalten
		$index = 0;

		for ($col = 0; $col < $spalten; $col++) {
			$xCol = $xStart + ($columnWidth * $col);
			$y = $yStart;

			// 10 Aufgaben pro Spalte
			for ($row = 0; $row < $proSpalte; $row++) {

				/** @var \Mathetrainer\Aufgabe $a */
				$a = $aufgaben[$index++];

				// Aufgabe in ihre Bestandteile zerlegen
				if ($a instanceof \Mathetrainer\PlusAufgabe) {
					$zahl1 = $a->summand1;
					$zahl2 = $a->summand2;
					$op = '+';
				} elseif ($a instanceof \Mathetrainer\MinusAufgabe) {
					$zahl1 = $a->minuend;
					$zahl2 = $a->subtrahend;
					$op = '-';
				}

				// Erste Zahl – rechtsbündig
				$pdf->SetXY($xCol, $y);
				$pdf->Cell($zahlBreite, $zeilenHoehe, $zahl1, 0, 0, 'R');

				// Operator
				$pdf->Cell($operatorBreite, $zeilenHoehe, " $op ", 0, 0, 'C');

				// Zweite Zahl – rechtsbündig
				$pdf->Cell($zahlBreite, $zeilenHoehe, $zahl2, 0, 0, 'R');

				// Gleichheitszeichen + freiraum für Antwort
				$pdf->Cell($ergebnisBreite, $zeilenHoehe, " =  ", 0, 1, 'L');

				$y += $zeilenHoehe;
			}
		}

		$pdf->SetFont('helvetica', '', 14);

		// Fußbereich: Zeit, Punktzahl
		$pdf->SetXY(60, $y+10); // ungefährer Fußpunkt A4; bei Bedarf anpassen
		$pdf->Write(0, "Zeit: __________        ___ von ".sizeof($aufgaben));


		$pdf->Output($datei, 'I'); // I = direkt im Browser anzeigen
	}
}
