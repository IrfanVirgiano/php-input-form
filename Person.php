<?php

class Person {
    private string $firstname;
    private string $lastname;
    private string $phoneNumber;
    private string $address;

    public function __construct(string $firstname, string $lastname, string $phoneNumber, string $address) {
        $this->firstname   = $this->sanitize($firstname);
        $this->lastname    = $this->sanitize($lastname);
        $this->phoneNumber = $this->sanitize($phoneNumber);
        $this->address     = $this->sanitize($address);
    }

    private function sanitize(string $value): string {
        return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
    }

    public function getFirstname(): string  { return $this->firstname; }
    public function getLastname(): string   { return $this->lastname; }
    public function getFullname(): string   { return $this->firstname . ' ' . $this->lastname; }
    public function getPhoneNumber(): string { return $this->phoneNumber; }
    public function getAddress(): string    { return $this->address; }

    public function isValid(): bool {
        return !empty($this->firstname)
            && !empty($this->lastname)
            && !empty($this->phoneNumber)
            && !empty($this->address);
    }
}
