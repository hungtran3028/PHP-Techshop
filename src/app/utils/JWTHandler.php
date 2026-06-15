<?php
/**
 * JWTHandler - Xử lý JSON Web Token
 * Bài 6: Bảo mật API với JWT (sử dụng firebase/php-jwt)
 */

// Load Composer autoload nếu có
$autoloadPath = __DIR__ . '/../../vendor/autoload.php';
if (file_exists($autoloadPath)) {
    require_once $autoloadPath;
}

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JWTHandler
{
    private $secret_key;
    private $algorithm;
    private $issuer;
    private $expire_hours;

    public function __construct()
    {
        $this->secret_key = getenv('JWT_SECRET') ?: 'techshop_secret_key_2025_cos340_hutech';
        $this->algorithm = 'HS256';
        $this->issuer = 'TechShop';
        $this->expire_hours = 24; // Token hết hạn sau 24 giờ
    }

    /**
     * Tạo JWT Token
     * @param array $data - Dữ liệu cần encode (id, username, role)
     * @return string JWT Token
     */
    public function encode($data)
    {
        $issuedAt = time();
        $expire = $issuedAt + ($this->expire_hours * 3600);

        $payload = [
            'iss' => $this->issuer,     // Issuer
            'iat' => $issuedAt,          // Issued at
            'exp' => $expire,            // Expiration
            'data' => $data              // User data
        ];

        return JWT::encode($payload, $this->secret_key, $this->algorithm);
    }

    /**
     * Giải mã JWT Token
     * @param string $token
     * @return object Decoded data
     * @throws Exception nếu token không hợp lệ
     */
    public function decode($token)
    {
        try {
            $decoded = JWT::decode($token, new Key($this->secret_key, $this->algorithm));
            return $decoded->data;
        } catch (\Firebase\JWT\ExpiredException $e) {
            throw new Exception('Token đã hết hạn');
        } catch (\Firebase\JWT\SignatureInvalidException $e) {
            throw new Exception('Chữ ký token không hợp lệ');
        } catch (\Exception $e) {
            throw new Exception('Token không hợp lệ: ' . $e->getMessage());
        }
    }
}
