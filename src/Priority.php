<?php

class Priority
{
    private const LEVELS = ["basse", "normale", "haute", "critique"];
    private string $value;

    public function __construct(string $value)
    {
        if (!in_array($value, self::LEVELS, true)) {
            throw new InvalidArgumentException("Priorité invalide.");
        }
        $this->value = $value;
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function isHigherThan(Priority $other): bool
    {
        $level = array_search($this->value, self::LEVELS, true);
        $otherLevel = array_search($other->getValue(), self::LEVELS, true);

        return $level > $otherLevel;
    }
}
