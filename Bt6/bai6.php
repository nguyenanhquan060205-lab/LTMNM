<?php

class BankAccount {
    // Thuộc tính của class
    public string $accountNumber;
    public string $accountHolder;
    public float $balance;

    // Hàm khởi tạo (Constructor)
    public function __construct(string $accountNumber, string $accountHolder, float $balance = 0) {
        $this->accountNumber = $accountNumber;
        $this->accountHolder = $accountHolder;
        $this->balance = $balance;
    }

    // Phương thức nạp tiền
    public function deposit(float $amount): void {
        if ($amount > 0) {
            $this->balance += $amount;
            echo "Da nap thanh cong " . number_format($amount) . " VND.<br>";
        } else {
            echo "So tien nap phai lon hon 0.<br>";
        }
    }

    // Phương thức rút tiền (có kiểm tra số dư)
    public function withdraw(float $amount): void {
        if ($amount <= 0) {
            echo "So tien rut phai lon hon 0.\n";
        } elseif ($amount > $this->balance) {
            echo "Rut tien that bai! So du khong du (Hien tai: " . number_format($this->balance) . " VND).<br>";
        } else {
            $this->balance -= $amount;
            echo "Da rut thanh cong " . number_format($amount) . " VND.<br>";
        }
    }

    // Phương thức hiển thị số dư
    public function displayBalance(): void {
        echo "--- Thong tin tai khoan ---<br>";
        echo "So TK: {$this->accountNumber}<br>";
        echo "Chu TK: {$this->accountHolder}<br>";
        echo "So du: " . number_format($this->balance) . " VND<br>";
        echo "--------------------------<br>";
    }
}

// --- CHAY THU NGHIEM ---

// Khoi tao tai khoan voi 500k
$myAccount = new BankAccount("123456789", "Nguyễn Anh Quân", 500000);

$myAccount->displayBalance(); // Hien thi so du ban dau: 500k
$myAccount->deposit(200000);  // Nap them 200k -> So du: 700k
$myAccount->withdraw(1000000); // Thu rut 1 trieu -> Bao loi thieu tien
$myAccount->withdraw(300000);  // Rut 300k hop le -> Con 400k
$myAccount->displayBalance(); // Kiem tra lai so du cuoi cung