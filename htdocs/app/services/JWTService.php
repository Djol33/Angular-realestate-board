<?php

class JWTService {
    private $secretKey;
    private $algorithm = 'HS256';
    private $expirationTime = 3600;
    
    public function __construct() {
        $this->secretKey = 'SDFVJKHDAJSIFHUJNDSIUOAFSHJUAFITEHJARUHRFUSTAIOFJSHUIRFEOUWFSH';
    }
    

    public function generateToken($payload) {
        $header = json_encode(['typ' => 'JWT', 'alg' => $this->algorithm]);
        
        $payload['iat'] = time();
        $payload['exp'] = time() + $this->expirationTime;
        $payload = json_encode($payload);
        
        $base64Header = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($header));
        $base64Payload = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($payload));
        
        $signature = hash_hmac('sha256', $base64Header . "." . $base64Payload, $this->secretKey, true);
        $base64Signature = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($signature));
        
        return $base64Header . "." . $base64Payload . "." . $base64Signature;
    }
    

    public function verifyToken($token) {
        $tokenParts = explode('.', $token);
        
        if (count($tokenParts) !== 3) {
            return false;
        }
        
        $header = base64_decode(str_replace(['-', '_'], ['+', '/'], $tokenParts[0]));
        $payload = base64_decode(str_replace(['-', '_'], ['+', '/'], $tokenParts[1]));
        $signatureProvided = $tokenParts[2];
        
        $base64Header = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($header));
        $base64Payload = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($payload));
        
        $signature = hash_hmac('sha256', $base64Header . "." . $base64Payload, $this->secretKey, true);
        $base64Signature = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($signature));
        
        if ($signatureProvided !== $base64Signature) {
            return false;
        }
        
        $payloadData = json_decode($payload, true);
        
        if (isset($payloadData['exp']) && $payloadData['exp'] < time()) {
            return false;
        }
        
        return $payloadData;
    }
    

    public function extractTokenFromHeader() {
        $headers = getallheaders();
        
        if (!isset($headers['Authorization']) && !isset($headers['authorization'])) {
            return null;
        }
        
        $authHeader = $headers['Authorization'] ?? $headers['authorization'];
        
        if (preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            return $matches[1];
        }
        
        return null;
    }
    

    public function getCurrentUser() {
        $token = $this->extractTokenFromHeader();
        
        if (!$token) {
            return false;
        }
        
        $payload = $this->verifyToken($token);
        
        if (!$payload) {
            return false;
        }
        
        return $payload;
    }

    public function refreshToken($token) {
        $payload = $this->verifyToken($token);
        
        if (!$payload) {
            return false;
        }
        
        unset($payload['iat'], $payload['exp']);
        
        return $this->generateToken($payload);
    }
}
