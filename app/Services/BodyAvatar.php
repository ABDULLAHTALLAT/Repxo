<?php

namespace App\Services;

use App\Models\BodyAssessment;

/**
 * يرسم جسم المشترك (واجهة أمامية) كـ SVG من القياسات المُدخلة،
 * ومعه خط متقطع للجسم المثالي، وتلوين الأجزاء الضعيفة.
 */
class BodyAvatar
{
    public static function svg(BodyAssessment $a, array $an, bool $male = true): string
    {
        $H = (float) $a->height_cm;
        $k = 520 / $H;                         // بكسل لكل سم
        $cx = 210;
        $top = 30;
        $y = fn (float $f) => $top + $f * $H * $k;       // موضع رأسي كنسبة من الطول
        $W = fn (?float $circ, float $mult = 1.0) => $circ ? $circ / M_PI * $mult * $k : null;   // عرض أمامي من المحيط

        $ideal = ($male ? ['neck' => 0.215, 'chest' => 0.56, 'waist' => 0.43, 'hip' => 0.53, 'arm' => 0.20, 'forearm' => 0.163, 'thigh' => 0.32, 'calf' => 0.215]
                        : ['neck' => 0.19, 'chest' => 0.5, 'waist' => 0.375, 'hip' => 0.56, 'arm' => 0.17, 'forearm' => 0.145, 'thigh' => 0.33, 'calf' => 0.205]);
        $get = fn (string $p) => $a->{$p} ?: $ideal[$p] * $H;       // لو القياس غير مُدخل نستخدم المثالي

        $build = function (callable $m) use ($get, $W, $a, $H, $k) {
            $chest = $W($m('chest'), 1.2); $waist = $W($m('waist'), 1.12); $hip = $W($m('hip'), 1.1);
            $sh = ($a->shoulders ? $a->shoulders * $k : $W($m('chest'), 1.35));
            return [
                'sh' => $sh, 'chest' => $chest, 'waist' => $waist, 'hip' => $hip,
                'neck' => $W($m('neck'), 1.0), 'arm' => $W($m('arm'), 1.0), 'fore' => $W($m('forearm'), 1.0),
                'thigh' => $W($m('thigh'), 1.0), 'calf' => $W($m('calf'), 1.0),
            ];
        };
        $real = $build($get);
        $idealM = $build(fn ($p) => $ideal[$p] * $H);
        $idealM['sh'] = $idealM['chest'] * 1.18;

        $status = fn ($p) => $an['parts'][$p]['status'] ?? 'ok';
        $col = fn ($p) => ['weak' => '#f59e0b', 'high' => '#ef4444', 'strong' => '#3b82f6', 'ok' => '#8fa3b5'][$status($p)];

        $fig = function (array $m, string $fill, string $stroke, string $dash = '', float $op = 1) use ($cx, $y, $k, $H, $col, $status) {
            $f = fn ($n) => number_format($n, 1, '.', '');
            $sy = $y(0.19); $cy = $y(0.27); $wy = $y(0.42); $hy = $y(0.52); $ky = $y(0.73); $ay = $y(0.955);
            $ex = $m['sh'] / 2;
            $s = '';
            $at = $dash ? "fill=\"none\" stroke=\"$stroke\" stroke-width=\"1.6\" stroke-dasharray=\"$dash\"" : "fill=\"$fill\" stroke=\"$stroke\" stroke-width=\"1\"";
            // الجذع
            $s .= '<path '.$at.' opacity="'.$op.'" d="M'.$f($cx - $m['neck'] / 2).' '.$f($y(0.15)).' L'.$f($cx - $ex).' '.$f($sy).
                ' Q'.$f($cx - $m['chest'] / 2 - 3).' '.$f($cy).' '.$f($cx - $m['chest'] / 2).' '.$f($cy + 10).
                ' Q'.$f($cx - $m['waist'] / 2).' '.$f($wy - 12).' '.$f($cx - $m['waist'] / 2).' '.$f($wy).
                ' Q'.$f($cx - $m['hip'] / 2).' '.$f($hy - 14).' '.$f($cx - $m['hip'] / 2).' '.$f($hy).
                ' L'.$f($cx + $m['hip'] / 2).' '.$f($hy).' Q'.$f($cx + $m['hip'] / 2).' '.$f($hy - 14).' '.$f($cx + $m['waist'] / 2).' '.$f($wy).
                ' Q'.$f($cx + $m['waist'] / 2).' '.$f($wy - 12).' '.$f($cx + $m['chest'] / 2).' '.$f($cy + 10).
                ' Q'.$f($cx + $m['chest'] / 2 + 3).' '.$f($cy).' '.$f($cx + $ex).' '.$f($sy).' L'.$f($cx + $m['neck'] / 2).' '.$f($y(0.15)).' Z"/>';
            // الأذرع: للجسم الحقيقي خطوط سميكة، وللمثالي حدود متقطعة (كبسولة)
            foreach ([-1, 1] as $sd) {
                $x0 = $cx + $sd * $ex; $x1 = $cx + $sd * ($ex + 20); $x2 = $cx + $sd * ($ex + 34);
                $e1 = $y(0.36); $e2 = $y(0.5);
                foreach ([[$x0, $sy + 8, $x1, $e1, $m['arm']], [$x1, $e1, $x2, $e2, $m['fore']]] as [$ax1, $ay1, $ax2, $ay2, $wd]) {
                    if (! $dash) {
                        $s .= '<line x1="'.$f($ax1).'" y1="'.$f($ay1).'" x2="'.$f($ax2).'" y2="'.$f($ay2).'" stroke="'.$fill.'" stroke-width="'.$f($wd).'" stroke-linecap="round" opacity="'.$op.'"/>';
                    } else {
                        $len = hypot($ax2 - $ax1, $ay2 - $ay1); $ang = rad2deg(atan2($ay2 - $ay1, $ax2 - $ax1)) - 90;
                        $s .= '<rect x="'.$f($ax1 - $wd / 2).'" y="'.$f($ay1 - $wd / 2).'" width="'.$f($wd).'" height="'.$f($len + $wd).'" rx="'.$f($wd / 2).'" fill="none" stroke="'.$stroke.'" stroke-width="1.6" stroke-dasharray="'.$dash.'" transform="rotate('.$f($ang).' '.$f($ax1).' '.$f($ay1).')"/>';
                    }
                }
                // الأرجل
                $lx = $cx + $sd * ($m['hip'] / 4 + 4);
                $s .= '<path '.$at.' opacity="'.$op.'" d="M'.$f($lx - $m['thigh'] / 2).' '.$f($hy - 4).' L'.$f($lx + $m['thigh'] / 2).' '.$f($hy - 4).
                    ' L'.$f($lx + $m['calf'] / 2 + 3).' '.$f($ky).' L'.$f($lx + $m['calf'] / 2 + 1).' '.$f($ay).' L'.$f($lx - $m['calf'] / 2 - 1).' '.$f($ay).' L'.$f($lx - $m['calf'] / 2 - 3).' '.$f($ky).' Z"/>';
            }
            if (! $dash) { foreach ([-1, 1] as $sd) { $s .= '<ellipse cx="'.$f($cx + $sd * ($m['hip'] / 4 + 4)).'" cy="'.$f($ay + 4).'" rx="'.$f($m['calf'] / 2 + 5).'" ry="5" fill="'.$fill.'" stroke="'.$stroke.'"/>'; } }
            // الرأس
            $hr = 0.065 * $H * $k * 0.62;
            $s .= $dash ? '' : '<ellipse cx="'.$cx.'" cy="'.$f($y(0.065)).'" rx="'.$f($hr).'" ry="'.$f($hr * 1.2).'" fill="'.$fill.'" stroke="'.$stroke.'"/>';

            return $s;
        };

        $svg = '<svg viewBox="0 0 420 590" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="رسم الجسم من القياسات" style="width:100%;max-width:420px">';
        $svg .= '<rect width="420" height="590" rx="18" fill="#f4f6f9"/>';
        $svg .= '<line x1="20" y1="'.($top + 520).'" x2="400" y2="'.($top + 520).'" stroke="#cfd7df" stroke-width="2"/>';
        $svg .= $fig($real, '#9fb2c4', '#5d7489');
        // تلوين الأجزاء بحسب الحالة (طبقات شفافة)
        $overlays = [
            ['chest', $cx, $y(0.285), $real['chest'] / 2 - 2, 20], ['waist', $cx, $y(0.4), $real['waist'] / 2 - 2, 16],
            ['hip', $cx, $y(0.495), $real['hip'] / 2 - 2, 14],
        ];
        foreach ($overlays as [$p, $ox, $oy, $rx, $ry]) {
            if (isset($an['parts'][$p]) && $status($p) !== 'ok') $svg .= '<ellipse cx="'.round($ox).'" cy="'.round($oy).'" rx="'.round($rx).'" ry="'.$ry.'" fill="'.$col($p).'" opacity=".45"/>';
        }
        foreach ([-1, 1] as $sd) {
            $lx = $cx + $sd * ($real['hip'] / 4 + 4);
            if (isset($an['parts']['thigh']) && $status('thigh') !== 'ok') $svg .= '<ellipse cx="'.round($lx).'" cy="'.round($y(0.63)).'" rx="'.round($real['thigh'] / 2 - 2).'" ry="34" fill="'.$col('thigh').'" opacity=".45"/>';
            if (isset($an['parts']['calf']) && $status('calf') !== 'ok') $svg .= '<ellipse cx="'.round($lx).'" cy="'.round($y(0.83)).'" rx="'.round($real['calf'] / 2).'" ry="26" fill="'.$col('calf').'" opacity=".45"/>';
            $ax = $cx + $sd * ($real['sh'] / 2 + 14);
            if (isset($an['parts']['arm']) && $status('arm') !== 'ok') $svg .= '<ellipse cx="'.round($ax).'" cy="'.round($y(0.31)).'" rx="'.round($real['arm'] / 2).'" ry="24" fill="'.$col('arm').'" opacity=".45"/>';
        }
        $svg .= $fig($idealM, 'none', '#16a34a', '5 4', 0.9);
        $svg .= '<g font-family="Tajawal,sans-serif" font-size="12" fill="#445566">';
        $svg .= '<text x="16" y="24" font-weight="700">الأخضر المتقطع = الجسم المثالي لنفس الطول</text>';
        $svg .= '</g></svg>';

        return $svg;
    }
}
