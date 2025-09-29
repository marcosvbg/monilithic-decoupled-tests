<?php

namespace App\Model;

class Category {
    
    public static string $table = 'category';
    private int $id;
    private int $id_department;
    private string $name;
    private bool $active;
    
    public function __construct() {
        
    }
    
    public function serialize(): array {
        return [
            'id' => $this->id,
            'id_department' => $this->id_department,
            'name' => $this->name,
            'active' => $this->active
        ];
    }
    
    public function getId(): int {
        return $this->id;
    }

    public function getId_department(): int {
        return $this->id_department;
    }

    public function getName(): string {
        return $this->name;
    }

    public function getActive(): bool {
        return $this->active;
    }

    public function setId(int $id): void {
        $this->id = $id;
    }

    public function setId_department(int $id_department): void {
        $this->id_department = $id_department;
    }

    public function setName(string $name): void {
        $this->name = $name;
    }

    public function setActive(bool $active): void {
        $this->active = $active;
    }

}
