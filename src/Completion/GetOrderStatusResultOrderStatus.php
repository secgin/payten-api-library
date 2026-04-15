<?php

namespace YG\Payten\Completion;

/**
 * @property-read string $ORD_ID Sipariş Numarası
 * @property-read string $CHARGE_TYPE_CD İşlem Tipi
 * @property-read string $ORIG_TRANS_AMT First Amount
 * @property-read string $CAPTURE_AMT İşlem Tutarı
 * @property-read string $TRANS_STAT İşlem Durumu
 * @property-read string $AUTH_DTTM Ön otorizasyon tarihi
 * @property-read string $CAPTURE_DTTM Öm otorizasyon kapama tarihi
 * @property-read string $AUTH_CODE Banka onay kodu
 * @property-read string $TRANS_ID İşlem numarası
 */
interface GetOrderStatusResultOrderStatus
{

}