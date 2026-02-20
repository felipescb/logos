@props(['url'])
<tr>
<td class="header">
<a href="{{ $url }}" style="display: inline-block;">
<img src="{{ $url }}/images/logo.svg" class="logo" alt="{{ config('app.name') }}" style="height: 50px; width: auto; vertical-align: middle;">
<span style="display: inline-block; vertical-align: middle; margin-left: 8px; font-size: 22px; font-weight: bold; color: #3d4852;">{{ config('app.name') }}</span>
</a>
</td>
</tr>
