<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consulta de Orden</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            background: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            width: 400px;
        }
        h2 {
            text-align: center;
        }
        input, button {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }
        button {
            background-color: #007bff;
            color: #fff;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
        .result {
            margin-top: 20px;
        }
        .status {
            font-weight: bold;
            color: green;
        }
        .error {
            color: red;
            text-align: center;
        }
        img {
            width: 100%;
            margin-top: 10px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Consulta tu Orden</h2>

        <form action="{{ route('search') }}" method="POST">
            @csrf
            <input type="text" name="invoice_number" placeholder="Número de factura" required>
            <input type="text" name="customer_number" placeholder="Número de cliente" required>
            <button type="submit">Buscar</button>
        </form>

        @isset($order)
            <div class="result">
                @if($order)
                    <p><strong>Cliente:</strong> {{ $order->customer_name }}</p>
                    <p><strong>Estado:</strong> <span class="status">{{ $order->status }}</span></p>

                    @if($order->status === 'In process')
                        <p><strong>Proceso:</strong> {{ $order->process_name }}</p>
                        <p><strong>Fecha:</strong> {{ $order->process_date }}</p>
                    @endif

                    @if($order->status === 'Delivered' && $order->evidence_photo)
                        <p><strong>Evidencia de entrega:</strong></p>
                        <img src="{{ asset('storage/' . $order->evidence_photo) }}" alt="Evidencia">
                    @endif
                @else
                    <p class="error">No se encontró ninguna orden con los datos proporcionados.</p>
                @endif
            </div>
        @endisset
    </div>
</body>
</html>