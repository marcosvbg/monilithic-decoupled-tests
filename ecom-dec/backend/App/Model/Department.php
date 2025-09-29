<?php

namespace App\Model;

class Department {
    
    public static string $table = 'department';
    private int $id;
    private string $name;
    private bool $active;
    
    public function __construct() {
        
    }
    
    public function serialize(): array {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'active' => $this->active
        ];
    }
    
    public function getTable(): string {
        return $this->table;
    }

    public function getId(): int {
        return $this->id;
    }

    public function getName(): string {
        return $this->name;
    }

    public function getActive(): bool {
        return $this->active;
    }

    public function setTable(string $table): void {
        $this->table = $table;
    }

    public function setId(int $id): void {
        $this->id = $id;
    }

    public function setName(string $name): void {
        $this->name = $name;
    }

    public function setActive(bool $active): void {
        $this->active = $active;
    }

}
