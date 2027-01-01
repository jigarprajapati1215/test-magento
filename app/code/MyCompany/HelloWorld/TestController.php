<?php
namespace MyCompany\HelloWorld;

class TestController {
    public function execute($userInput) {
        $unusedVar = "hello";
        $password = "admin123"; // Hardcoded password (Security Hotspot/Vulnerability)

        if ($userInput == "test") {
            if ($userInput == "test") { // Duplicate condition (Bug/Code Smell)
                echo "Test matched";
            }
        }

        eval($userInput); // Dangerous function (Vulnerability)
    }
}
