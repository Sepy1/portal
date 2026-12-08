<div class="form-card distribution-fields-card">
    <fieldset class="launch-mode-field">
        <legend>Lokasi aplikasi</legend>
        <label class="check-field">
            <input type="radio" name="distribution_channel" value="portal" @checked(old('distribution_channel', $application->distribution_channel ?: 'portal') === 'portal')>
            <span><strong>Aplikasi Portal</strong><small>Tampil pada halaman utama portal dan dibuka melalui URL.</small></span>
        </label>
        <label class="check-field">
            <input type="radio" name="distribution_channel" value="store" @checked(old('distribution_channel', $application->distribution_channel) === 'store')>
            <span><strong>Aplikasi BKK Store</strong><small>Hanya tampil di BKK APP Store dan didistribusikan sebagai APK.</small></span>
        </label>
    </fieldset>
</div>
