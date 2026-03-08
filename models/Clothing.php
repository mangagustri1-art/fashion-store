<?php
namespace Models;

class Clothing extends Product {

    private string $material;

    public function setMaterial(string $material): void {
        $this->material = $material;
    }

    public function getInfo(): string {
        return "Bahan: " . $this->material;
    }
}