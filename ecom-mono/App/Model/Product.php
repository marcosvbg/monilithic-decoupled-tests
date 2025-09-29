<?php

namespace App\Model;

class Product {

    public static string $table = 'products';
    private int $id;
    private ?int $department_id;
    private string $name;
    private float $price;
    private string $created_at;
    private bool $active;
    private string $description;
    private string $image_url;

    /* public function __construct(?int $id = null, ?string $name = null, ?float $price = null, ?string $category = null, ?string $created_at = null, ?bool $active = null, ?string $description = null, ?string $title = null) {
      $this->id = $id ?? 0;
      $this->name = $name ?? '';
      $this->price = $price ?? 0;
      $this->category = $category ?? '';
      $this->created_at = $created_at ?? date('Y-m-d');
      $this->active = $active ?? false;
      $this->description = $description ?? '';
      $this->title = $title ?? '';
      } */

    public function __construct() {
        
    }

    public function serialize(): array {
        return [
            'id' => $this->id,
            'department_id' => $this->department_id,
            'name' => $this->name,
            'price' => $this->price,
            'created_at' => $this->created_at,
            'active' => $this->active,
            'description' => $this->description,
            'image_url' => $this->image_url
        ];
    }

    public static function getTable(): string {
        return self::$table;
    }

    public function getId(): int {
        return $this->id;
    }

    public function getDepartment_id(): ?int {
        return $this->department_id;
    }

    public function getName(): string {
        return $this->name;
    }

    public function getPrice(): float {
        return $this->price;
    }

    public function getCreated_at(): string {
        return $this->created_at;
    }

    public function getActive(): bool {
        return $this->active;
    }

    public function getDescription(): string {
        return $this->description;
    }

    public function getImage_url(): string {
        return $this->image_url;
    }

    public static function setTable(string $table): void {
        self::$table = $table;
    }

    public function setId(int $id): void {
        $this->id = $id;
    }

    public function setDepartment_id(?int $department_id): void {
        $this->department_id = $department_id;
    }

    public function setName(string $name): void {
        $this->name = $name;
    }

    public function setPrice(float $price): void {
        $this->price = $price;
    }

    public function setCreated_at(string $created_at): void {
        $this->created_at = $created_at;
    }

    public function setActive(bool $active): void {
        $this->active = $active;
    }

    public function setDescription(string $description): void {
        $this->description = $description;
    }

    public function setImage_url(string $image_url): void {
        $this->image_url = $image_url;
    }

}
