<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\PairingToken;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DeviceController extends Controller
{
    public function index(Request $request): View
    {
        $merchant = $request->user()->merchant->load('plan');
        $pairingToken = $request->session()->get('pairing_token');
        $pairingPayload = null;
        $pairingQrSvg = null;

        if ($pairingToken !== null) {
            $pairingPayload = json_encode([
                'v' => 1,
                'api' => url('/api/v1'),
                'token' => $pairingToken,
            ], JSON_UNESCAPED_SLASHES);

            $pairingQrSvg = (new Writer(new ImageRenderer(new RendererStyle(260, 1), new SvgImageBackEnd)))
                ->writeString($pairingPayload);
        }

        return view('dashboard.devices', [
            'merchant' => $merchant,
            'devices' => Device::latest('paired_at')->get(),
            'canPair' => $merchant->canPairAnotherDevice(),
            'pairingToken' => $pairingToken,
            'pairingPayload' => $pairingPayload,
            'pairingQrSvg' => $pairingQrSvg,
        ]);
    }

    public function createPairingToken(Request $request): RedirectResponse
    {
        $merchant = $request->user()->merchant;

        if (! $merchant->canPairAnotherDevice()) {
            return back()->withErrors(['pairing' => __('Your plan\'s device limit is reached. Upgrade or revoke an old device.')]);
        }

        return redirect()->route('devices.index')->with('pairing_token', PairingToken::issueFor($merchant));
    }

    public function destroy(Device $device): RedirectResponse
    {
        $device->update(['revoked_at' => now()]);

        return back()->with('status', __('Device revoked.'));
    }
}
