package id.pratama.antri

import android.Manifest
import android.annotation.SuppressLint
import android.app.Activity
import android.app.AlertDialog
import android.bluetooth.BluetoothAdapter
import android.bluetooth.BluetoothDevice
import android.bluetooth.BluetoothSocket
import android.content.pm.PackageManager
import android.graphics.Color
import android.graphics.Typeface
import android.graphics.drawable.GradientDrawable
import android.os.Build
import android.os.Bundle
import android.text.InputType
import android.view.Gravity
import android.view.View
import android.view.ViewGroup
import android.view.WindowInsets
import android.widget.*
import org.json.JSONArray
import org.json.JSONObject
import java.net.HttpURLConnection
import java.net.URL
import java.util.UUID
import java.util.concurrent.Executors

class MainActivity : Activity() {
    private val forest = Color.rgb(16, 63, 49)
    private val forestLight = Color.rgb(29, 91, 67)
    private val leaf = Color.rgb(35, 111, 76)
    private val lime = Color.rgb(201, 229, 133)
    private val mint = Color.rgb(232, 243, 234)
    private val canvas = Color.rgb(245, 248, 244)
    private val ink = Color.rgb(24, 43, 34)
    private val muted = Color.rgb(103, 120, 110)
    private val outline = Color.rgb(222, 232, 222)
    private val prefs by lazy { getSharedPreferences("pratama_antri", MODE_PRIVATE) }
    private val io = Executors.newSingleThreadExecutor()
    private val spp = UUID.fromString("00001101-0000-1000-8000-00805F9B34FB")

    private lateinit var root: LinearLayout
    private lateinit var topInset: View
    private lateinit var bottomInset: View
    private lateinit var locationList: LinearLayout
    private lateinit var pageMessage: TextView
    private lateinit var printerButton: Button
    private var printer: BluetoothDevice? = null
    private var isProcessing = false
    private var locations = JSONArray()

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        buildUi()
        requestBluetoothPermissionIfNeeded()
        restorePrinter()
        val savedUrl = prefs.getString("server_url", "") ?: ""
        if (savedUrl.isNotBlank()) loadLocations(savedUrl)
        else showMessage("Atur URL API melalui Pengaturan untuk memuat daftar lokasi.")
    }

    private fun buildUi() {
        root = LinearLayout(this).apply {
            orientation = LinearLayout.VERTICAL
            setBackgroundColor(canvas)
        }
        topInset = View(this).apply { setBackgroundColor(forest) }
        root.addView(topInset, LinearLayout.LayoutParams(ViewGroup.LayoutParams.MATCH_PARENT, 0))

        val header = LinearLayout(this).apply {
            orientation = LinearLayout.HORIZONTAL
            gravity = Gravity.CENTER_VERTICAL
            setPadding(dp(20), dp(16), dp(16), dp(18))
            setBackgroundColor(forest)
        }
        val brandMark = TextView(this).apply {
            text = "PA"
            textSize = 16f
            setTextColor(forest)
            setTypeface(null, Typeface.BOLD)
            gravity = Gravity.CENTER
            background = rounded(lime, lime, dp(16).toFloat())
        }
        header.addView(brandMark, LinearLayout.LayoutParams(dp(48), dp(48)).apply { rightMargin = dp(12) })
        val brandText = LinearLayout(this).apply { orientation = LinearLayout.VERTICAL }
        brandText.addView(TextView(this).apply {
            text = "PRATAMA ANTRI"
            textSize = 18f
            setTextColor(Color.WHITE)
            setTypeface(null, Typeface.BOLD)
        })
        brandText.addView(TextView(this).apply {
            text = "Ambil nomor antrian"
            textSize = 13f
            setTextColor(Color.rgb(205, 226, 211))
            setPadding(0, dp(2), 0, 0)
        })
        header.addView(brandText, LinearLayout.LayoutParams(0, ViewGroup.LayoutParams.WRAP_CONTENT, 1f))
        val settingsButton = Button(this).apply {
            text = "⚙  API"
            contentDescription = "Pengaturan URL API"
            setTextColor(Color.WHITE)
            textSize = 13f
            isAllCaps = false
            typeface = Typeface.DEFAULT_BOLD
            background = rounded(forestLight, Color.rgb(72, 129, 95), dp(14).toFloat())
            setPadding(dp(12), dp(4), dp(12), dp(4))
            setOnClickListener { showSettings() }
        }
        header.addView(settingsButton, LinearLayout.LayoutParams(ViewGroup.LayoutParams.WRAP_CONTENT, dp(46)))
        root.addView(header)

        val content = LinearLayout(this).apply {
            orientation = LinearLayout.VERTICAL
            setPadding(dp(18), dp(20), dp(18), dp(12))
        }
        content.addView(TextView(this).apply {
            text = "Pilih Lokasi"
            textSize = 25f
            setTextColor(ink)
            setTypeface(null, Typeface.BOLD)
        })
        content.addView(TextView(this).apply {
            text = "Tekan lokasi untuk mengambil dan mencetak nomor antrian."
            textSize = 14f
            setTextColor(muted)
            setPadding(0, dp(5), 0, dp(16))
        })
        pageMessage = TextView(this).apply {
            text = "URL API belum diatur.\nAtur alamat server lewat Pengaturan API untuk memuat lokasi."
            textSize = 14f
            setTextColor(forestLight)
            setLineSpacing(dp(3).toFloat(), 1f)
            setPadding(dp(16), dp(14), dp(16), dp(14))
            background = rounded(mint, outline, dp(16).toFloat())
            setOnClickListener {
                if ((prefs.getString("server_url", "") ?: "").isBlank()) showSettings()
            }
        }
        content.addView(pageMessage)
        locationList = LinearLayout(this).apply { orientation = LinearLayout.VERTICAL }
        content.addView(locationList)
        val scroll = ScrollView(this).apply { addView(content) }
        root.addView(scroll, LinearLayout.LayoutParams(ViewGroup.LayoutParams.MATCH_PARENT, 0, 1f))

        val controls = LinearLayout(this).apply {
            orientation = LinearLayout.HORIZONTAL
            gravity = Gravity.CENTER_VERTICAL
            setPadding(dp(12), dp(8), dp(12), dp(8))
            setBackgroundColor(canvas)
        }
        printerButton = Button(this).apply {
            text = "PILIH PRINTER"
            isAllCaps = false
            textSize = 13f
            typeface = Typeface.DEFAULT_BOLD
            setTextColor(forest)
            background = rounded(mint, outline, dp(14).toFloat())
            setPadding(dp(8), dp(2), dp(8), dp(2))
            setOnClickListener { choosePrinter() }
        }
        controls.addView(printerButton, LinearLayout.LayoutParams(0, dp(54), 1f).apply { rightMargin = dp(8) })
        controls.addView(Button(this).apply {
            text = "↻  Muat ulang"
            isAllCaps = false
            textSize = 13f
            typeface = Typeface.DEFAULT_BOLD
            setTextColor(Color.WHITE)
            background = rounded(leaf, leaf, dp(14).toFloat())
            setPadding(dp(8), dp(2), dp(8), dp(2))
            setOnClickListener { loadLocations() }
        }, LinearLayout.LayoutParams(0, dp(54), 1f))
        root.addView(controls)

        bottomInset = View(this).apply { setBackgroundColor(Color.rgb(16, 45, 36)) }
        root.addView(bottomInset, LinearLayout.LayoutParams(ViewGroup.LayoutParams.MATCH_PARENT, 0))
        root.setOnApplyWindowInsetsListener { _, insets ->
            val top = if (Build.VERSION.SDK_INT >= 30) insets.getInsets(WindowInsets.Type.statusBars()).top else insets.systemWindowInsetTop
            val bottom = if (Build.VERSION.SDK_INT >= 30) insets.getInsets(WindowInsets.Type.navigationBars()).bottom else insets.systemWindowInsetBottom
            topInset.layoutParams = topInset.layoutParams.apply { height = top }
            bottomInset.layoutParams = bottomInset.layoutParams.apply { height = bottom }
            if (Build.VERSION.SDK_INT >= 30) WindowInsets.CONSUMED else insets.consumeSystemWindowInsets()
        }
        setContentView(root)
        root.requestApplyInsets()
    }

    private fun showSettings() {
        val input = EditText(this).apply {
            hint = "https://alamat-server-pratama-antri"
            setSingleLine(true)
            inputType = InputType.TYPE_CLASS_TEXT or InputType.TYPE_TEXT_VARIATION_URI
            setText(prefs.getString("server_url", "") ?: "")
            setSelection(text.length)
        }
        val content = LinearLayout(this).apply {
            orientation = LinearLayout.VERTICAL
            setPadding(dp(22), dp(8), dp(22), 0)
            addView(TextView(this@MainActivity).apply {
                text = "Masukkan URL dasar API Pratama Antri. Contoh: https://antrian.example.id"
                textSize = 14f
                setTextColor(Color.rgb(71, 85, 105))
                setPadding(0, 0, 0, dp(8))
            })
            addView(input)
        }
        val dialog = AlertDialog.Builder(this)
            .setTitle("Pengaturan API")
            .setView(content)
            .setNegativeButton("BATAL", null)
            .setPositiveButton("SIMPAN", null)
            .create()
        dialog.setOnShowListener {
            dialog.getButton(AlertDialog.BUTTON_POSITIVE).setOnClickListener {
                val base = input.text.toString().trim().trimEnd('/')
                if (!base.startsWith("http://") && !base.startsWith("https://")) {
                    input.error = "URL harus diawali http:// atau https://"
                    return@setOnClickListener
                }
                prefs.edit().putString("server_url", base).apply()
                dialog.dismiss()
                loadLocations(base)
            }
        }
        dialog.show()
    }

    private fun loadLocations(base: String = prefs.getString("server_url", "") ?: "") {
        val normalizedBase = base.trim().trimEnd('/')
        if (!normalizedBase.startsWith("http://") && !normalizedBase.startsWith("https://")) {
            showMessage("Atur URL API melalui menu Pengaturan.", error = true)
            return
        }
        showMessage("Memuat daftar lokasi…")
        io.execute {
            try {
                val response = requestJson("$normalizedBase/api/public/locations", "GET")
                val data = response.getJSONArray("data")
                runOnUiThread {
                    locations = data
                    renderLocations()
                    showMessage(if (data.length() == 0) "Belum ada lokasi aktif." else "Pilih lokasi untuk langsung mengambil tiket.")
                }
            } catch (e: Exception) {
                runOnUiThread { showMessage(e.message ?: "Gagal memuat lokasi. Periksa server dan jaringan.", error = true) }
            }
        }
    }

    private fun renderLocations() {
        locationList.removeAllViews()
        for (i in 0 until locations.length()) {
            val item = locations.optJSONObject(i) ?: continue
            val open = item.optBoolean("is_open")
            val full = item.optBoolean("is_queue_full")
            val enabled = open && !full && !isProcessing
            val card = LinearLayout(this).apply {
                orientation = LinearLayout.VERTICAL
                setPadding(dp(16), dp(15), dp(16), dp(15))
                background = rounded(Color.WHITE, outline, dp(18).toFloat())
                elevation = dp(2).toFloat()
                alpha = if (enabled) 1f else 0.72f
                isClickable = enabled
                isFocusable = enabled
                setOnClickListener { onLocationSelected(item) }
            }
            val titleRow = LinearLayout(this).apply { orientation = LinearLayout.HORIZONTAL; gravity = Gravity.CENTER_VERTICAL }
            titleRow.addView(TextView(this).apply {
                text = item.optString("name", "Lokasi")
                textSize = 17f
                setTextColor(ink)
                setTypeface(null, Typeface.BOLD)
            }, LinearLayout.LayoutParams(0, ViewGroup.LayoutParams.WRAP_CONTENT, 1f))
            val badgeText = when {
                full -> "PENUH"
                !open -> "TUTUP"
                else -> "BUKA"
            }
            val badgeColor = when {
                full -> Color.rgb(255, 243, 218)
                !open -> Color.rgb(238, 241, 238)
                else -> mint
            }
            val badgeTextColor = when {
                full -> Color.rgb(143, 93, 22)
                !open -> muted
                else -> forestLight
            }
            titleRow.addView(TextView(this).apply {
                text = badgeText
                textSize = 10f
                setTextColor(badgeTextColor)
                setTypeface(null, Typeface.BOLD)
                gravity = Gravity.CENTER
                setPadding(dp(10), dp(6), dp(10), dp(6))
                background = rounded(badgeColor, badgeColor, dp(20).toFloat())
            })
            card.addView(titleRow)
            val detail = item.optString("description").takeIf { it.isNotBlank() } ?: when {
                full -> "Antrian hari ini penuh"
                !open -> "Saat ini tutup"
                else -> "Lokasi layanan Pratama Antri"
            }
            card.addView(TextView(this).apply {
                text = detail
                textSize = 13f
                setTextColor(muted)
                setPadding(0, dp(5), 0, dp(10))
            })
            if (enabled) card.addView(TextView(this).apply {
                text = "Ambil nomor  →  cetak tiket"
                textSize = 12f
                setTextColor(leaf)
                setTypeface(null, Typeface.BOLD)
            })
            locationList.addView(card, LinearLayout.LayoutParams(ViewGroup.LayoutParams.MATCH_PARENT, ViewGroup.LayoutParams.WRAP_CONTENT).apply {
                bottomMargin = dp(12)
            })
        }
    }

    private fun onLocationSelected(location: JSONObject) {
        if (isProcessing) return
        if (printer == null) {
            choosePrinter { createAndPrint(location) }
            return
        }
        createAndPrint(location)
    }

    private fun createAndPrint(location: JSONObject) {
        if (isProcessing) return
        val savedBase = prefs.getString("server_url", "") ?: ""
        if (savedBase.isBlank()) return
        isProcessing = true
        renderLocations()
        showMessage("Membuat tiket untuk ${location.optString("name")}…")
        io.execute {
            try {
                val response = requestJson(
                    "$savedBase/api/public/locations/${location.getInt("id")}/tickets",
                    "POST",
                    JSONObject(),
                )
                val ticket = response.getJSONObject("data")
                runOnUiThread { showMessage("Tiket ${ticket.optString("ticket_number")} dibuat. Mengirim ke printer…") }
                printReceipt(ticket)
                runOnUiThread {
                    isProcessing = false
                    showMessage("Tiket ${ticket.optString("ticket_number")} berhasil dicetak.")
                    renderLocations()
                    loadLocations(savedBase)
                }
            } catch (e: Exception) {
                runOnUiThread {
                    isProcessing = false
                    showMessage(e.message ?: "Tiket gagal dibuat atau dicetak.", error = true)
                    renderLocations()
                }
            }
        }
    }

    private fun requestJson(url: String, method: String, body: JSONObject? = null): JSONObject {
        val connection = (URL(url).openConnection() as HttpURLConnection).apply {
            requestMethod = method
            connectTimeout = 15000
            readTimeout = 15000
            setRequestProperty("Accept", "application/json")
            if (body != null) {
                doOutput = true
                setRequestProperty("Content-Type", "application/json; charset=utf-8")
            }
        }
        try {
            if (body != null) connection.outputStream.use { it.write(body.toString().toByteArray(Charsets.UTF_8)) }
            val status = connection.responseCode
            val stream = if (status in 200..299) connection.inputStream else connection.errorStream
            val text = stream?.bufferedReader(Charsets.UTF_8)?.use { it.readText() }.orEmpty()
            val json = if (text.isNotBlank()) JSONObject(text) else JSONObject()
            if (status !in 200..299) throw IllegalStateException(json.optString("message", "Server mengembalikan error $status"))
            return json
        } finally {
            connection.disconnect()
        }
    }

    private fun requestBluetoothPermissionIfNeeded() {
        if (Build.VERSION.SDK_INT >= 31 && checkSelfPermission(Manifest.permission.BLUETOOTH_CONNECT) != PackageManager.PERMISSION_GRANTED) {
            requestPermissions(arrayOf(Manifest.permission.BLUETOOTH_CONNECT), 41)
        }
    }

    @SuppressLint("MissingPermission")
    private fun restorePrinter() {
        if (Build.VERSION.SDK_INT >= 31 && checkSelfPermission(Manifest.permission.BLUETOOTH_CONNECT) != PackageManager.PERMISSION_GRANTED) return
        val adapter = BluetoothAdapter.getDefaultAdapter() ?: return
        val savedAddress = prefs.getString("printer_address", null)
        printer = if (savedAddress != null) adapter.bondedDevices?.firstOrNull { it.address == savedAddress }
        else adapter.bondedDevices?.singleOrNull()
        if (printer != null && savedAddress == null) prefs.edit().putString("printer_address", printer?.address).apply()
        refreshPrinterButton()
    }

    override fun onRequestPermissionsResult(requestCode: Int, permissions: Array<out String>, grantResults: IntArray) {
        super.onRequestPermissionsResult(requestCode, permissions, grantResults)
        if (requestCode == 41 && grantResults.isNotEmpty() && grantResults[0] == PackageManager.PERMISSION_GRANTED) restorePrinter()
    }

    @SuppressLint("MissingPermission")
    private fun choosePrinter(afterChoose: (() -> Unit)? = null) {
        if (Build.VERSION.SDK_INT >= 31 && checkSelfPermission(Manifest.permission.BLUETOOTH_CONNECT) != PackageManager.PERMISSION_GRANTED) {
            requestBluetoothPermissionIfNeeded()
            showMessage("Izinkan Bluetooth lalu pilih printer.", error = true)
            return
        }
        val adapter = BluetoothAdapter.getDefaultAdapter()
        if (adapter == null) {
            showMessage("Perangkat ini tidak memiliki Bluetooth.", error = true)
            return
        }
        if (!adapter.isEnabled) {
            showMessage("Aktifkan Bluetooth terlebih dahulu.", error = true)
            return
        }
        val devices = adapter.bondedDevices?.toList().orEmpty()
        if (devices.isEmpty()) {
            showMessage("Pair printer dari Pengaturan Bluetooth Android terlebih dahulu.", error = true)
            return
        }
        val labels = devices.map { "${it.name ?: "Printer Bluetooth"}  (${it.address})" }.toTypedArray()
        AlertDialog.Builder(this)
            .setTitle("Pilih printer thermal")
            .setItems(labels) { _, which ->
                printer = devices[which]
                prefs.edit().putString("printer_address", printer?.address).apply()
                refreshPrinterButton()
                showMessage("Printer siap. Tiket berikutnya dicetak langsung.")
                afterChoose?.invoke()
            }
            .setNegativeButton("Batal", null)
            .show()
    }

    private fun refreshPrinterButton() {
        printerButton.text = printer?.let { "▣  ${it.name ?: "PRINTER SIAP"}" } ?: "▣  Pilih printer"
    }

    @SuppressLint("MissingPermission")
    private fun printReceipt(ticket: JSONObject) {
        val device = printer ?: throw IllegalStateException("Pilih printer Bluetooth terlebih dahulu.")
        var socket: BluetoothSocket? = null
        try {
            socket = device.createRfcommSocketToServiceRecord(spp)
            socket.connect()
            socket.outputStream.use { stream -> stream.write(buildReceipt(ticket)); stream.flush() }
        } finally {
            try { socket?.close() } catch (_: Exception) { }
        }
    }

    private fun buildReceipt(ticket: JSONObject): ByteArray {
        val out = ArrayList<Byte>()
        fun bytes(vararg values: Int) = values.forEach { out.add(it.toByte()) }
        fun text(value: String) = value.toByteArray(Charsets.UTF_8).forEach { out.add(it) }
        bytes(0x1B, 0x40)
        bytes(0x1B, 0x61, 1); text("PRATAMA ANTRI\n")
        bytes(0x1B, 0x61, 0); text("${ticket.optString("location_name")}\n")
        text("--------------------------------\n")
        bytes(0x1B, 0x61, 1); bytes(0x1D, 0x21, 0x11)
        text("${ticket.optString("ticket_number")}\n")
        bytes(0x1D, 0x21, 0x00); text("NOMOR ANTRIAN\n\n")
        bytes(0x1B, 0x61, 0)
        if (ticket.optString("service_category").isNotBlank()) text("Layanan : ${ticket.optString("service_category")}\n")
        if (ticket.optString("customer_name").isNotBlank()) text("Nama    : ${ticket.optString("customer_name")}\n")
        text("Tanggal : ${ticket.optString("created_at")}\n")
        text("Posisi  : ${ticket.optInt("position")}\n")
        text("Est. tunggu: ${ticket.optInt("estimated_wait_time")} menit\n")
        text("--------------------------------\n")
        bytes(0x1B, 0x61, 1); text("Silakan menunggu nomor Anda\ndipanggil. Terima kasih.\n\n\n")
        bytes(0x1D, 0x56, 0x00)
        return out.toByteArray()
    }

    private fun showMessage(message: String, error: Boolean = false) {
        if (!::pageMessage.isInitialized) return
        pageMessage.text = message
        pageMessage.setTextColor(if (error) Color.rgb(151, 65, 50) else forestLight)
        pageMessage.background = rounded(
            if (error) Color.rgb(253, 239, 234) else mint,
            if (error) Color.rgb(246, 215, 203) else outline,
            dp(16).toFloat(),
        )
    }

    private fun rounded(color: Int, strokeColor: Int, radius: Float): GradientDrawable = GradientDrawable().apply {
        setColor(color)
        setStroke(dp(1), strokeColor)
        cornerRadius = radius
    }

    private fun dp(value: Int): Int = (value * resources.displayMetrics.density).toInt()
}
