export function readSocket(value) {
  const sockets = new Set(
    (String(value ?? '').match(/\b(?:LGA\s*\d{3,4}|AM[2-5]\+?|FM[12]\+?|sTR5|sTRX4|TR4)(?!\w)/gi) || [])
      .map(socket => socket.replace(/\s/g, '').toUpperCase())
  )
  return sockets.size === 1 ? [...sockets][0] : ''
}

export function readMemoryType(value) {
  const types = new Set(
    (String(value ?? '').match(/\bDDR\s*[2-5]\b/gi) || [])
      .map(type => type.replace(/\s/g, '').toUpperCase())
  )
  return types.size === 1 ? [...types][0] : ''
}

export function checkCompatibility({ cpuSocket, boardSocket, cpuBrand, boardCpuBrand, ramType, boardRamType, psuWatts, requiredWatts }) {
  const cpu = readSocket(cpuSocket)
  const board = readSocket(boardSocket)
  const ram = readMemoryType(ramType)
  const boardRam = readMemoryType(boardRamType)
  const psu = Number(psuWatts)
  const required = Number(requiredWatts)
  const brandMismatch = cpuBrand && boardCpuBrand &&
    cpuBrand.trim().toLowerCase() !== boardCpuBrand.trim().toLowerCase()

  return {
    socket: brandMismatch || (cpu && board && cpu !== board) ? 'mismatch' : cpu && board ? 'match' : 'unknown',
    memory: !ram || !boardRam ? 'unknown' : ram === boardRam ? 'match' : 'mismatch',
    power: !Number.isFinite(psu) || !Number.isFinite(required) || psu <= 0 || required <= 0
      ? 'unknown'
      : psu >= required ? 'match' : 'mismatch',
  }
}
