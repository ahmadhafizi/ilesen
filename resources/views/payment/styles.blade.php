<style>
    .checkout {
        max-width: 680px;
        margin: 2rem auto;
        padding: 0 1rem;
        color: #2E2E3A;
    }
    .checkout-card {
        background: #fff;
        border-radius: 24px;
        box-shadow: 0 18px 50px rgba(46,46,58,0.12);
        overflow: hidden;
    }
    .checkout-head {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1.5rem 2rem;
        background: #5046e5;
        color: #fff;
    }
    .checkout-head img {
        flex-shrink: 0;
        width: 132px;
        padding: 9px 10px 5px;
        border-radius: 14px;
        background: #fff;
    }
    .checkout-head small {
        display: block;
        color: #E4E1FF;
    }
    .checkout-head h1 {
        margin: 0;
        font-size: 1.35rem;
        font-weight: 700;
        line-height: 1.3;
    }
    .checkout-body {
        padding: 1.75rem 2rem 2rem;
    }
    .checkout-details {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem 1.5rem;
        margin: 0 0 1.75rem;
        padding: 1.25rem;
        border-radius: 14px;
        background: #F7F5FF;
    }
    .checkout-details dt {
        font-size: 0.8rem;
        font-weight: 400;
        color: #6B6B80;
    }
    .checkout-details dd {
        margin: 0;
        font-weight: 600;
        overflow-wrap: anywhere;
    }
    .checkout h2 {
        margin: 0 0 0.5rem;
        font-size: 1rem;
        font-weight: 700;
    }
    .checkout-item {
        padding: 0.85rem 0;
        border-bottom: 1px solid #ECEAF6;
    }
    .checkout-row {
        display: flex;
        justify-content: space-between;
        gap: 1.5rem;
        font-weight: 600;
    }
    .checkout-row span:first-child {
        min-width: 0;
        overflow-wrap: anywhere;
    }
    .checkout-row span:last-child {
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }
    .checkout-line {
        margin-top: 0.4rem;
        font-size: 0.85rem;
        font-weight: 400;
        color: #6B6B80;
    }
    .checkout-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.25rem 0 0;
        font-weight: 600;
    }
    .checkout-total strong {
        font-size: 1.9rem;
        font-weight: 700;
        color: #5046e5;
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }
    .checkout-note {
        margin: 1rem 0 0;
        padding: 0.85rem 1rem;
        border-radius: 12px;
        background: #FFF6DF;
        font-size: 0.875rem;
        color: #6B4A00;
    }
    .checkout-result {
        padding: 2.25rem 2rem 1.75rem;
        text-align: center;
        background: #F7F5FF;
    }
    .checkout-result img {
        width: 120px;
        margin-bottom: 1.5rem;
    }
    .checkout-status {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 76px;
        height: 76px;
        margin: 0 auto 1.25rem;
        border-radius: 50%;
        font-size: 2rem;
        color: #fff;
    }
    .checkout-status.is-success {
        background: #1E8E5A;
    }
    .checkout-status.is-failed {
        background: #D13B3B;
    }
    .checkout-status.is-pending {
        background: #C77700;
    }
    .checkout-result h1 {
        margin: 0 0 0.35rem;
        font-size: 1.5rem;
        font-weight: 700;
    }
    .checkout-result p {
        margin: 0;
        color: #6B6B80;
    }
    .checkout-result strong {
        display: block;
        margin-top: 1.25rem;
        font-size: 2.25rem;
        line-height: 1.2;
        font-variant-numeric: tabular-nums;
    }
    .checkout-facts {
        margin: 0;
    }
    .checkout-facts div {
        display: flex;
        justify-content: space-between;
        gap: 1.5rem;
        padding: 0.85rem 0;
        border-bottom: 1px solid #ECEAF6;
    }
    .checkout-facts dt {
        font-weight: 400;
        color: #6B6B80;
    }
    .checkout-facts dd {
        margin: 0;
        font-weight: 600;
        text-align: right;
        overflow-wrap: anywhere;
    }
    .checkout-actions {
        display: grid;
        gap: 0.5rem;
        margin-top: 1.75rem;
    }
    .checkout-pay {
        margin-top: 2rem;
    }
    .checkout-methods {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.75rem;
        margin-bottom: 1.25rem;
    }
    .checkout-methods label {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem;
        border: 2px solid #E3E0F2;
        border-radius: 14px;
        font-weight: 600;
        line-height: 1.3;
        cursor: pointer;
        transition: border-color 0.15s, background 0.15s;
    }
    .checkout-methods label i {
        font-size: 1.25rem;
        color: #5046e5;
    }
    .checkout-methods label:hover {
        border-color: #A9A2F2;
    }
    .checkout-methods input:checked + label {
        border-color: #5046e5;
        background: #F7F5FF;
    }
    .checkout-methods input:focus-visible + label {
        outline: 3px solid #C5BFF7;
        outline-offset: 2px;
    }
    .checkout .form-select {
        padding: 0.8rem 1rem;
        border-radius: 12px;
    }
    .checkout .btn {
        padding: 0.9rem;
        border-radius: 14px;
        font-weight: 600;
    }
    @media (max-width: 575px) {
        .checkout {
            margin: 1rem auto;
            padding: 0 0.75rem;
        }
        .checkout-head {
            flex-direction: column;
            align-items: flex-start;
            padding: 1.25rem;
        }
        .checkout-body {
            padding: 1.25rem;
        }
        .checkout-details {
            grid-template-columns: 1fr;
            gap: 0.75rem;
        }
        .checkout-methods {
            grid-template-columns: 1fr;
        }
        .checkout-result {
            padding: 1.75rem 1.25rem 1.5rem;
        }
        .checkout-facts div {
            display: block;
        }
        .checkout-facts dt {
            font-size: 0.8rem;
        }
        .checkout-facts dd {
            text-align: left;
        }
    }
</style>
