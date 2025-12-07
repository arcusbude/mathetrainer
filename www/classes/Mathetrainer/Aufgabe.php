<?php

namespace Mathetrainer;

abstract class Aufgabe
{
	/**
	 * Prüft, ob eine Aufgabe inhaltlich gleich einer anderen ist.
	 * Jede Unterklasse implementiert dies individuell.
	 */
	abstract public function equals(Aufgabe $other): bool;

	/**
	 * String-Darstellung einer Aufgabe (z. B. "7 + 5 = ").
	 */
	abstract public function __toString(): string;

	abstract public function istNullAufgabe(): bool;

	abstract public function gibSchwierigkeit(): int;

	abstract public function ergebnis(): int;
}
