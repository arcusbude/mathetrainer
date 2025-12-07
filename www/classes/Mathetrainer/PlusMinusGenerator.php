<?php

namespace Mathetrainer;

class PlusMinusGenerator {
	const MAX_SUMME = 25;
	const MAX_MINUEND = 20;
	const MAX_NULL_AUFGABEN = 4;
	const ZIEL_SCHWIERIGKEIT = 8;
	/**
	 * @var PlusAufgabe[] $aufgaben ;
	 */
	public array $aufgaben = array();
	private int $countNullAufgaben = 0;
	private int $anzahl;


	public function __construct(int $anzahl) {
		$this->anzahl = $anzahl;
	}

	/**
	 * Generiert eine Liste von Aufgaben (plus & minus gemischt, ohne Duplikate).
	 *
	 * @return Aufgabe[]
	 */
	public function generiere(): array
	{
		$this->aufgaben = [];

		while (count($this->aufgaben) < $this->anzahl) {
			$neueAufgabe = $this->erstelleZufaelligeAufgabe();

			if ($this->darfAufgenommenWerden($neueAufgabe)) {
				error_log("Schwierigkeit: ".$this->aktuelleSchwierigkeit());
				$this->addAufgabe($neueAufgabe);
			}
		}
		shuffle($this->aufgaben);
		return $this->aufgaben;
	}

	private function addAufgabe(Aufgabe $neueAufgabe): void {
		$this->countNullAufgaben += $neueAufgabe->istNullAufgabe() ? 1 : 0;
		$this->aufgaben[] = $neueAufgabe;
	}

	private function aktuelleSchwierigkeit(): float {
		$sum = 0;
		$count = 0;
		foreach($this->aufgaben as $aufgabe) {
			$sum += $aufgabe->gibSchwierigkeit();
			$count++;
		}
		return $count == 0 ? 0 : $sum/$count;
	}

	private function darfAufgenommenWerden(Aufgabe $neueAufgabe): bool {
		if ($this->enthaelt($neueAufgabe)) {
			return false;
		}
		if ($this->countNullAufgaben == self::MAX_NULL_AUFGABEN && $neueAufgabe->istNullAufgabe()) {
			return false;
		}
		if (sizeof($this->aufgaben) > $this->anzahl*0.3) {
			if (($this->aktuelleSchwierigkeit() - self::ZIEL_SCHWIERIGKEIT) >= 1) {
				if ($neueAufgabe->gibSchwierigkeit() > self::ZIEL_SCHWIERIGKEIT) {
					error_log("neue Aufgabe mit Schwierigkeit ".$neueAufgabe->gibSchwierigkeit()." verworfen.");
					return false;
				}
			}
			if (($this->aktuelleSchwierigkeit() - self::ZIEL_SCHWIERIGKEIT) <= -1) {
				if ($neueAufgabe->gibSchwierigkeit() < self::ZIEL_SCHWIERIGKEIT) {
					error_log("neue Aufgabe mit Schwierigkeit ".$neueAufgabe->gibSchwierigkeit()." verworfen.");
					return false;
				}
			}
		}
		error_log("neue Aufgabe mit Schwierigkeit ".$neueAufgabe->gibSchwierigkeit()." übernommen.");
		return true;
	}

	/**
	 * Erstellt eine zufällige Plus- oder Minusaufgabe.
	 */
	private function erstelleZufaelligeAufgabe(): Aufgabe
	{
		// Zufällig Plus oder Minus
		if (rand(0, 1) === 0) {
			return new PlusAufgabe(self::MAX_SUMME);
		} else {
			return new MinusAufgabe(self::MAX_MINUEND);
		}
	}

	/**
	 * Prüft, ob die Aufgabe bereits existiert (Duplikatvermeidung).
	 */
	private function enthaelt(Aufgabe $needle): bool
	{
		foreach ($this->aufgaben as $existing) {
			if ($existing->equals($needle)) {
				return true;
			}
		}
		return false;
	}

}