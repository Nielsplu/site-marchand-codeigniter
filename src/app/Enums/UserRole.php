<?php

namespace App\Enums;

enum UserRole: string
{
    case ADMIN   = 'ADMIN';
    case SELLER  = 'SELLER';
    case CLIENT  = 'CUSTOMER'; // Mapped to 'CUSTOMER' in DB
}
