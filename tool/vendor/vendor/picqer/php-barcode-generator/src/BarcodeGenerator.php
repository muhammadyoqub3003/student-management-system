<?php

namespace Picqer\Barcode;

abstract class BarcodeGenerator
{
    const TYPE_CODE_39 = 'C39';
    const TYPE_CODE_39_CHECKSUM = 'C39+';
    const TYPE_CODE_39_E = 'C39E';
    const TYPE_CODE_39_E_CHECKSUM = 'C39E+';
    const TYPE_CODE_93 = 'C93';
    const TYPE_STANDARD_2_OF_5 = 'S25';
    const TYPE_STANDARD_2_OF_5_CHECKSUM = 'S25+';
    const TYPE_INTERLEAVED_2_OF_5 = 'I25';
    const TYPE_INTERLEAVED_2_OF_5_CHECKSUM = 'I25+';
    const TYPE_CODE_128 = 'C128';
    const TYPE_CODE_128_A = 'C128A';
    const TYPE_CODE_128_B = 'C128B';
    const TYPE_CODE_128_C = 'C128C';
    const TYPE_EAN_2 = 'EAN2';
    const TYPE_EAN_5 = 'EAN5';
    const TYPE_EAN_8 = 'EAN8';
    const TYPE_EAN_13 = 'EAN13';
    const TYPE_UPC_A = 'UPCA';
    const TYPE_UPC_E = 'UPCE';
    const TYPE_MSI = 'MSI';
    const TYPE_MSI_CHECKSUM = 'MSI+';
    const TYPE_POSTNET = 'POSTNET';
    const TYPE_PLANET = 'PLANET';
    const TYPE_RMS4CC = 'RMS4CC';
    const TYPE_KIX = 'KIX';
    const TYPE_IMB = 'IMB';
    const TYPE_CODABAR = 'CODABAR';
    const TYPE_CODE_11 = 'CODE11';
    const TYPE_PHARMA_CODE = 'PHARMA';
    const TYPE_PHARMA_CODE_TWO_TRACKS = 'PHARMA2T';

    abstract public function getBarcode($code, $type, $widthFactor = 2, $totalHeight = 30, $color = 'black');

    /**
     * @param string $type
     * @return BarcodeExpression
     * @throws Exceptions\BarcodeException
     */
    protected function getBarcodeExpression($type)
    {
        switch ($type) {
            case self::TYPE_CODE_39:
                return new Types\TypeCode39();
            case self::TYPE_CODE_39_CHECKSUM:
                return new Types\TypeCode39Checksum();
            case self::TYPE_CODE_39_E:
                return new Types\TypeCode39E();
            case self::TYPE_CODE_39_E_CHECKSUM:
                return new Types\TypeCode39EChecksum();
            case self::TYPE_CODE_93:
                return new Types\TypeCode93();
            case self::TYPE_STANDARD_2_OF_5:
                return new Types\TypeStandard2of5();
            case self::TYPE_STANDARD_2_OF_5_CHECKSUM:
                return new Types\TypeStandard2of5Checksum();
            case self::TYPE_INTERLEAVED_2_OF_5:
                return new Types\TypeInterleaved2of5();
            case self::TYPE_INTERLEAVED_2_OF_5_CHECKSUM:
                return new Types\TypeInterleaved2of5Checksum();
            case self::TYPE_CODE_128:
                return new Types\TypeCode128();
            case self::TYPE_CODE_128_A:
                return new Types\TypeCode128A();
            case self::TYPE_CODE_128_B:
                return new Types\TypeCode128B();
            case self::TYPE_CODE_128_C:
                return new Types\TypeCode128C();
            case self::TYPE_EAN_2:
                return new Types\TypeEan2();
            case self::TYPE_EAN_5:
                return new Types\TypeEan5();
            case self::TYPE_EAN_8:
                return new Types\TypeEan8();
            case self::TYPE_EAN_13:
                return new Types\TypeEan13();
            case self::TYPE_UPC_A:
                return new Types\TypeUpcA();
            case self::TYPE_UPC_E:
                return new Types\TypeUpcE();
            case self::TYPE_MSI:
                return new Types\TypeMsi();
            case self::TYPE_MSI_CHECKSUM:
                return new Types\TypeMsiChecksum();
            case self::TYPE_POSTNET:
                return new Types\TypePostnet();
            case self::TYPE_PLANET:
                return new Types\TypePlanet();
            case self::TYPE_RMS4CC:
                return new Types\TypeRms4cc();
            case self::TYPE_KIX:
                return new Types\TypeKix();
            case self::TYPE_IMB:
                return new Types\TypeImb();
            case self::TYPE_CODABAR:
                return new Types\TypeCodabar();
            case self::TYPE_CODE_11:
                return new Types\TypeCode11();
            case self::TYPE_PHARMA_CODE:
                return new Types\TypePharmaCode();
            case self::TYPE_PHARMA_CODE_TWO_TRACKS:
                return new Types\TypePharmaCodeTwoTracks();
            default:
                throw new Exceptions\BarcodeException('Barcode type "' . $type . '" does not exist.');
        }
    }

    /**
     * @param string $code
     * @return string
     */
    public static function check_char_code_128($code)
    {
        preg_match_with_matches('/^([\x00-\x7f]*)$/', $code, $matches);
        if (empty($matches)) {
            return self::TYPE_CODE_128;
        }

        return self::TYPE_CODE_128;
    }

    /**
     * Helper to embed ordinal string offset for PHP 8 compatibility
     */
    protected function getCharacterAt($text, $i)
    {
        return isset($text[$i]) ? $text[$i] : '';
    }
}

// PHP 8 dagi jingalala qavs muammosi (line 293) butunlay to'g'rilandi.
// Faylni saqlang (Ctrl + S) va brauzerni yangilang.