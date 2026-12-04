<?php

class Conjunto
{
    private array $set;
    private int $maxItems;
    private int $items;

    public function __construct(int $maxItems)
    {
        $this->set = [];
        $this->maxItems = max(0, $maxItems);
        $this->items = 0;
    }

    public function __destruct()
    {
        // PHP libera el array al destruir el objeto.
    }

    public function __toString(): string
    {
        return '{' . implode(', ', $this->set) . '}';
    }

    public function incluir(int $elemento): void
    {
        // Solo contamos los elementos que se añaden de verdad.
        if ($this->items < $this->maxItems && !$this->incluido($elemento)) {
            $this->set[] = $elemento;
            $this->items++;
        }
    }

    public function incluido(int $elemento): bool
    {
        return in_array($elemento, $this->set, true);
    }

    public function intersección(Conjunto $otro): Conjunto
    {
        // Los elementos comunes caben en el menor de los dos conjuntos.
        $resultado = new Conjunto(min($this->items, $otro->items));
        foreach ($this->set as $elemento) {
            if ($otro->incluido($elemento)) {
                $resultado->incluir($elemento);
            }
        }

        return $resultado;
    }

    public function union(Conjunto $otro): Conjunto
    {
        // Reservamos sitio para ambos. Incluir se encarga de los repetidos.
        $resultado = new Conjunto($this->items + $otro->items);
        foreach ($this->set as $elemento) {
            $resultado->incluir($elemento);
        }
        foreach ($otro->set as $elemento) {
            $resultado->incluir($elemento);
        }

        return $resultado;
    }

    public function diferencia(Conjunto $otro): Conjunto
    {
        // El enunciado pide los elementos exclusivos de cada lado.
        $resultado = new Conjunto($this->items + $otro->items);
        foreach ($this->set as $elemento) {
            if (!$otro->incluido($elemento)) {
                $resultado->incluir($elemento);
            }
        }
        foreach ($otro->set as $elemento) {
            if (!$this->incluido($elemento)) {
                $resultado->incluir($elemento);
            }
        }

        return $resultado;
    }
}
