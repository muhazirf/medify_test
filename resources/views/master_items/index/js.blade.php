<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>

<script>
    var start_date = '';
    var end_date = '';
    var data_per_fetch = 500;
    var data_fetched = 0;

    $(document).ready(function() {
        $('#table').DataTable({
            searching: false,
            order: [[0, 'desc']],
        });
        getData()
    });

    $('.btn-get-data').click(function() {
        getData()
    })

    function getData(){
        const domain ="{{ url('') }}";

        $('#loading-filter').show();
        var dataTableObj = $('#table').DataTable();
        var filter_kode = $('#filter-kode').val()
        var filter_nama = $('#filter-nama').val()
        var filter_harga_min = $('#filter-harga-min').val()
        var filter_harga_max = $('#filter-harga-max').val()
        dataTableObj.clear().draw();

        $.ajax({
            url: '{{url("master-items/search")}}',
            dataType: 'json',
            tryCount: 0,
            retryLimit: 3,
            data: 'kode=' + filter_kode + '&nama=' + filter_nama + '&hargamin=' + filter_harga_min + '&hargamax=' + filter_harga_max,
            success: function(results) {
                var data = results.data

                $.each(data, function(index, item) {
                    array_temp = [];

                    var kode = item.kode;
                    $imgHtml = iconProduct(item.foto, domain)
                    var html = `<a href="{{url('master-items/view/')}}/` + kode + `" class="btn btn-primary">View</a>`
                    var harga_jual = priceCalculation(item.harga_beli, item.laba)
                    // Build array sesuai urutan column table
                    array_temp.push(item.kode);
                    array_temp.push(item.nama);
                    array_temp.push(imgHtml);
                    array_temp.push(item.jenis);
                    array_temp.push(item.harga_beli);
                    array_temp.push(harga_jual);
                    array_temp.push(item.supplier);
                    array_temp.push(html);

                    dataTableObj.row.add(array_temp).draw(true);
                });
                $('#loading-filter').hide();
            },
            error: function(xhr, textStatus, errorThrown) {
                this.tryCount++;
                if (this.tryCount <= this.retryLimit) {
                    $.ajax(this);
                    return;
                }
                alert('Terjadi kesalahan server, tidak dapat mengambil data')
                $('#loading-filter').hide();

                return;
            }
        })
    }

    function iconProduct(foto, domain) {

        if(foto !== '') {
            var imgUrl = `${domain}/storage/${foto}`;

            return imgHtml = `<img src="${imgUrl}" width="70">`;
        } else   {
            return imgHtml = '';
        }
    }

    function priceCalculation(harga_beli, laba){
       var harga_jual = harga_beli + harga_beli * laba / 100;
       return harga_jual = Math.round(harga_jual);
    }
</script>