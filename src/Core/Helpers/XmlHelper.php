<?php

namespace YG\Payten\Core\Helpers;

use DOMDocument;
use DOMElement;
use SimpleXMLElement;

final class XmlHelper
{
    private const ROOT_ELEMENT = 'CC5Request';

    // ARRAY → XML
    public static function convert(array $data): string
    {
        $xml = new DOMDocument('1.0', 'UTF-8');
        $xml->formatOutput = true;

        $rootNode = $xml->createElement(self::ROOT_ELEMENT);
        $xml->appendChild($rootNode);

        self::append($xml, $rootNode, $data);

        return $xml->saveXML($xml->documentElement);
    }

    private static function append(DOMDocument $xml, DOMElement $parentNode, array $data): void
    {
        foreach ($data as $key => $value)
        {

            $elementName = is_numeric($key)
                ? 'item'
                : self::sanitizeElementName((string)$key);

            if (is_array($value))
            {
                $childNode = $xml->createElement($elementName);
                $parentNode->appendChild($childNode);

                self::append($xml, $childNode, $value);
                continue;
            }

            $childNode = $xml->createElement($elementName);
            $childNode->appendChild(
                $xml->createTextNode((string)$value)
            );

            $parentNode->appendChild($childNode);
        }
    }

    // XML → ARRAY
    public static function toArray(string $xmlString): array
    {
        libxml_use_internal_errors(true);

        $xml = simplexml_load_string($xmlString, "SimpleXMLElement", LIBXML_NOCDATA);

        if ($xml === false)
        {
            throw new Exception("Invalid XML");
        }

        return self::xmlNodeToArray($xml);
    }

    private static function xmlNodeToArray(SimpleXMLElement $node)
    {
        $result = [];

        // Child node var mı?
        if ($node->count() > 0)
        {

            foreach ($node->children() as $childName => $child)
            {

                $value = self::xmlNodeToArray($child);

                // Aynı isimden birden fazla varsa array yap
                if (isset($result[$childName]))
                {
                    if (!is_array($result[$childName]) || !isset($result[$childName][0]))
                    {
                        $result[$childName] = [$result[$childName]];
                    }
                    $result[$childName][] = $value;
                } else
                {
                    $result[$childName] = $value;
                }
            }

            return $result;
        }

        // Leaf node → string
        return trim((string)$node);
    }

    private static function sanitizeElementName(string $name): string
    {
        $name = preg_replace('/[^a-zA-Z0-9_\-\.]/', '', $name) ?? 'item';

        if ($name === '')
        {
            return 'item';
        }

        if (preg_match('/^[0-9]/', $name))
        {
            return 'item_' . $name;
        }

        return $name;
    }
}