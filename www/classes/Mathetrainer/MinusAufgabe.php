<?php

namespace Mathetrainer;

class MinusAufgabe extends Aufgabe
{
	public int $minuend;
	public int $subtrahend;

	public function __construct($max)
	{
		$this->minuend = rand(0, $max);
		$this->subtrahend = rand(0,$this->minuend);
	}

	public function equals(Aufgabe $other): bool
	{
		return $other instanceof self
			&& $this->minuend === $other->minuend
			&& $this->subtrahend === $other->subtrahend;
	}

	public function __toString(): string
	{
		return "{$this->minuend} - {$this->subtrahend} = ";
	}

	public function istNullAufgabe(): bool {
		return ($this->minuend == 0 || $this->subtrahend == 0)
			|| ($this->minuend == $this->subtrahend);
	}

	public function gibSchwierigkeit(): int {
		if ($this->istNullAufgabe()) {
			return 0;
		}
		$schwierigkeit = 0;
		$zehnerueberlauf =
			intdiv($this->ergebnis(),10) != intdiv(max($this->minuend,$this->subtrahend),10);
		if ($zehnerueberlauf) {
			$schwierigkeit += 6;
		}

		if (min($this->minuend,$this->subtrahend) >= 5) {
			$schwierigkeit += 2;
		}
		if (min($this->minuend,$this->subtrahend) > 7) {
			$schwierigkeit += 2;
		}
		return $schwierigkeit;
	}

	public function ergebnis(): int {
		return $this->minuend - $this->subtrahend;
	}
}
