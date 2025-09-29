<?php

namespace App\Model;

class Client {

    public static string $table = "clients";
    private int $id;
    private string $name;
    private string $gender;
    private string $phone;
    private string $email;
    private string $pwd;
    private string $created_at;
    private bool $active;
    
    public function __construct() {
        
    }

    public function serialize(): array {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'gender' => $this->gender,
            'phone' => $this->phone,
            'email' => $this->email,
            'pwd' => $this->pwd,
            'created_at' => $this->created_at,
            'active' => $this->active,
        ];
    }
    
    public static function getTable(): string {
        return self::$table;
    }

    public function getId(): int {
        return $this->id;
    }

    public function getName(): string {
        return $this->name;
    }

    public function getGender(): string {
        return $this->gender;
    }

    public function getPhone(): string {
        return $this->phone;
    }

    public function getEmail(): string {
        return $this->email;
    }

    public function getPwd(): string {
        return $this->pwd;
    }

    public function getCreated_at(): string {
        return $this->created_at;
    }

    public function getActive(): bool {
        return $this->active;
    }

    public static function setTable(string $table): void {
        self::$table = $table;
    }

    public function setId(int $id): void {
        $this->id = $id;
    }

    public function setName(string $name): void {
        $this->name = $name;
    }

    public function setGender(string $gender): void {
        $this->gender = $gender;
    }

    public function setPhone(string $phone): void {
        $this->phone = $phone;
    }

    public function setEmail(string $email): void {
        $this->email = $email;
    }

    public function setPwd(string $pwd): void {
        $this->pwd = $pwd;
    }

    public function setCreated_at(string $created_at): void {
        $this->created_at = $created_at;
    }

    public function setActive(bool $active): void {
        $this->active = $active;
    }
}
