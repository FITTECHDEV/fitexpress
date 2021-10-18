from ClassicUPS import UPSConnection

# Credentials obtained from the UPS website
ups = UPSConnection('CDA76E412E375CD1','Shop2shopapi','Fit@2021', '9W376F', debug=True) # Use the UPS sandbox API rather than prod

# tracking = ups.tracking_info('1Z12345E0291980793')
# print(tracking.in_transit)
# print(tracking.delivered)

from_addr = {
    'name': 'Freight In Time',
    'address1': 'El Dama Park, Peponi Road',
    'city': 'NAIROBI',
    'state': '',
    'country': 'KE',
    'postal_code': '00100',
    'phone': '0791179389'
}
to_addr = {
    'name': 'President',
    'address1': '1600 Pennsylvania Ave',
    'city': 'Nairobi',
    'state': '',
    'country': 'KE',
    'postal_code': '00100',
    'phone': '072024561111'
}
dimensions = {  # in inches
    'length': 1,
    'width': 4,
    'height': 9
}
weight = 10  # in lbs

# Create the shipment. Use file_format='EPL' for a thermal-printer-compatible EPL
shipment = ups.create_shipment(from_addr, to_addr, dimensions, weight, dimensions_unit='CM', weight_unit='KGS', shipping_service='ups_saver', file_format='GIF')

# Print information about our shipment
print(shipment.cost)
print(shipment.tracking_number)

# Save the shipping label to print, email, etc
shipment.save_label(open('label.gif', 'wb'))
