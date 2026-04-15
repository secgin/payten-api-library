<?php

namespace YG\Payten\Api;

use YG\Payten\Core\Abstracts\Request\AbstractRequest;

class ThreeDPay extends AbstractRequest
{
    /**
     * @param string $storeType       Üye iş yerinin ödeme modeli. Olası değerler: pay_hosting, 3d_pay_hosting, 3d
     * @param string $transactionType İşlem Tipi. Harf ya da rakam, geçerli değerler: Auth, PreAuth, PostAuth, Void,
     *                                Credit
     * @param float  $amount          Rakam, ondalık rakamlar “,” veya “.” ile ayrılır. Karakter kullanılmaz.
     * @param string $orderId         Harf ya da rakam, maksimum 64 karakter
     * @param string $cardNumber      Maksimum 20 rakam
     * @param string $expireYear      4 rakam
     * @param string $expireMonth     2 rakam
     * @param string $cvv
     * @param string $okUrl
     * @param string $failUrl
     * @return ThreeDPay
     */
    public static function create(string $storeType,
                                  string $transactionType,
                                  float  $amount,
                                  string $orderId,
                                  string $cardNumber,
                                  string $expireYear,
                                  string $expireMonth,
                                  string $cvv,
                                  string $okUrl,
                                  string $failUrl): ThreeDPay
    {
        return new self([
            'clientid' => '',
            'storetype' => $storeType,
            'hash' => '',
            'hashalgorithm' => 'ver3',
            'islemtipi' => $transactionType,
            'amount' => $amount,
            'currency' => '949',
            'oid' => $orderId,
            'okUrl' => $okUrl,
            'failUrl' => $failUrl,
            'lang' => 'tr',

            'pan' => $cardNumber,
            'Ecom_Payment_Card_ExpDate_Year' => $expireYear,
            'Ecom_Payment_Card_ExpDate_Month' => $expireMonth,
            'cv2' => $cvv
        ]);
    }

    public function setHash(string $hash, string $hashalgorithm = 'ver3'): ThreeDPay
    {
        $this->setParam('hash', $hash);
        $this->setParam('hashalgorithm', $hashalgorithm);
        return $this;
    }

    /**
     * @param string $currency ISO para birimi kodu. Rakam, 3 rakam (TL için 949)
     * @return $this
     */
    public function setCurrency(string $currency): ThreeDPay
    {
        $this->setParam('currency', $currency);
        return $this;
    }

    /**
     * @param string $value Türkçe için "tr" , İngilizce için "en"
     */
    public function setLang(string $value): ThreeDPay
    {
        $this->setParam('lang', $value);
        return $this;
    }

    /**
     * @param int $installment Taksit adedi (Peşin işlemlerde taksit Parametresi boş gönderilmelidir.
     */
    public function setInstallment(int $installment): ThreeDPay
    {
        $this->setParam('taksit', $installment);
        return $this;
    }
}