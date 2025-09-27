<?php 

namespace App\Enum;

use Symfony\Component\TypeInfo\Type\EnumType;

/**
 * 
 */
abstract class ProfileEnumType extends EnumType
{
    public const SIGN_LANGUAGE_INTERPRETER = 1;
    public const INTERMEDIATOR = 2;
    public const PROFESSIONAL_SIGNER = 3;

}