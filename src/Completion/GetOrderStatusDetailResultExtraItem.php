<?php

namespace YG\Payten\Completion;

/**
 * @property-read string $CHARGE_TYPE_CD İşlem tipi
 * @property-read string $TRANS_STAT İşlem durumu
 * @property-read string $ORIG_TRANS_AMT
 * @property-read string $CAPTURE_AMT İşlem tutarı
 * @property-read string $AUTH_DTTM Ön otorizasyon tarihi
 * @property-read string $CAPTURE_DTTM Öm otorizasyon kapama tarihi
 * @property-read string $VOID_DTTM
 * @property-read string $HOST_REF_NUM
 * @property-read string $AUTH_CODE Banka onay kodu
 * @property-read string $PROC_RET_CD
 * @property-read string $TRANS_ID İşlem numarası
 * @property-read string $SETTLEID
 */
interface GetOrderStatusDetailResultExtraItem
{

}