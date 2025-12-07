<?php

namespace Mathetrainer;

class PlusAufgabe extends Aufgabe
{
	public int $summand1;
	public int $summand2;

	public function __construct(int $max)
	{
		$this->summand1 = rand(0, $max);
		$this->summand2 = rand(0, $max - $this->summand1);

	}

	public function equals(Aufgabe $other): bool
	{
		return $other instanceof self
			&& $this->summand1 === $other->summand1
			&& $this->summand2 === $other->summand2;
	}

	public function __toString(): string
	{
		return "{$this->summand1} + {$this->summand2} = ";
	}


	public function istNullAufgabe(): bool {
		return ($this->summand1 == 0 || $this->summand2 == 0);
	}

	public function gibSchwierigkeit(): int {
		if ($this->istNullAufgabe()) {
			return 0;
		}
		if ($this->ergebnis() <= 10) {
			return 3;
		}
		$schwierigkeit = 3;
		$zehnerueberlauf =
			intdiv($this->ergebnis(),10) != intdiv(max($this->summand1,$this->summand2),10);
		if ($zehnerueberlauf) {
			$schwierigkeit += 3;
		}

		if (min($this->summand1,$this->summand2) >= 5) {
			$schwierigkeit += 2;
		}
		if (min($this->summand1,$this->summand2) > 7) {
			$schwierigkeit += 2;
		}
		return $schwierigkeit;
	}

	public function ergebnis(): int {
		return $this->summand1 + $this->summand2;
	}
}