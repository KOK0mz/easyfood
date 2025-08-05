<?php

namespace App;

enum OrderStatus: string
{
    case PENDING = "pending";
    case PROCESSING = "preparing";
    case DELIVERING = "delivering";
    case COMPLETED = "completed";
    case CANCELED = "canceled";
}
