<div class="towerWidget" style="background-image: url('[[+image]]')">

    <style>
        .tower-widget .body {
            padding: 0 !important;
            max-height: none !important;
        }

        .towerWidget {
            background: #1f75bd center / cover no-repeat;
        }

        .towerWidget__content {
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            min-height: 260px;
            padding: 40px;
            background: linear-gradient(90deg, rgba(0, 0, 0, .6), rgba(0, 0, 0, .25));
        }

        .towerWidget .towerWidget__title {
            max-width: 640px;
            margin: 0;
            padding: 0;
            color: #fff;
            font-size: 28px;
            font-weight: bold;
            line-height: 1.25;
        }

        .towerWidget .towerWidget__text {
            max-width: 640px;
            margin: 12px 0 0;
            color: #fff;
            font-size: 16px;
            line-height: 1.5;
        }

        .towerWidget .towerWidget__button {
            display: inline-block;
            margin-top: 24px;
            padding: 12px 20px;
            border-radius: 3px;
            background: #fff;
            color: #1a2b3c;
            font-size: 14px;
            font-weight: bold;
            line-height: 1.2;
            text-decoration: none;
        }

        .towerWidget .towerWidget__button:hover,
        .towerWidget .towerWidget__button:focus {
            background: #e6edf3;
            color: #1a2b3c;
        }
    </style>

    <div class="towerWidget__content">
        <h2 class="towerWidget__title">[[+title]]</h2>
        [[+text]]
        [[+button]]
    </div>
</div>
